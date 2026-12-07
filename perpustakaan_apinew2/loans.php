<?php
require_once __DIR__ . '/bootstrap.php';

function find_loan(int $id): array {
    $st = db()->prepare(LOAN_SELECT . ' WHERE l.id=?');
    $st->execute([$id]);
    $r = $st->fetch();
    if (!$r) throw new ApiError('Data peminjaman tidak ditemukan', 404);
    return $r;
}
function find_loan_for(array $session, int $id): array {
    $r = find_loan($id);
    if ($session['role'] === 'user' && (int)$r['user_id'] !== $session['id'])
        throw new ApiError('Akses ditolak', 403);
    return $r;
}

switch (action()) {
    case 'borrow': {
        $s = auth('user');
        sync_expired();
        $bookId = num('book_id');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE')->execute([$s['id']]);
            $st = $pdo->prepare('SELECT stok FROM books WHERE id=? AND arsip=0 FOR UPDATE');
            $st->execute([$bookId]);
            $stok = $st->fetchColumn();
            $st = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE user_id=? AND status='Aktif'");
            $st->execute([$s['id']]);
            $active = (int)$st->fetchColumn();

            if ($active >= MAX_ACTIVE) { $pdo->rollBack(); ok(['result' => 'limit']); }
            if ($stok === false) { $pdo->rollBack(); ok(['result' => 'not_found']); }
            if ((int)$stok <= 0) { $pdo->rollBack(); ok(['result' => 'out_of_stock']); }

            $st = $pdo->prepare("SELECT 1 FROM loans WHERE user_id=? AND book_id=? AND status='Aktif'");
            $st->execute([$s['id'], $bookId]);
            if ($st->fetchColumn()) { $pdo->rollBack(); ok(['result' => 'already']); }

            $pdo->prepare('INSERT INTO loans(user_id,book_id,tgl_pinjam,tgl_berakhir,status)
                           VALUES (?,?,NOW(),DATE_ADD(NOW(), INTERVAL ' . DURATION_DAYS . " DAY),'Aktif')")
                ->execute([$s['id'], $bookId]);
            $loanId = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE books SET stok=stok-1 WHERE id=?')->execute([$bookId]);
            $pdo->commit();
            ok(['result' => 'success', 'loan_id' => $loanId]);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
    case 'return': {
        $s = auth('user');
        sync_expired();
        $id = num('id');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $upd = $pdo->prepare("UPDATE loans SET status='Selesai', tgl_dikembalikan=NOW()
                                  WHERE id=? AND user_id=? AND status='Aktif'");
            $upd->execute([$id, $s['id']]);
            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                $loan = find_loan_for($s, $id); 
                throw new ApiError('Peminjaman ini sudah selesai.');
            }
            $bk = $pdo->prepare('SELECT book_id FROM loans WHERE id=?');
            $bk->execute([$id]);
            $pdo->prepare('UPDATE books SET stok=stok+1 WHERE id=?')->execute([(int)$bk->fetchColumn()]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        ok(loan_row(find_loan($id)));
    }
    case 'mine': {
        $s = auth('user');
        sync_expired();
        $st = db()->prepare(LOAN_SELECT . " WHERE l.user_id=?
            ORDER BY (l.status='Aktif') DESC, l.tgl_pinjam DESC, l.id DESC");
        $st->execute([$s['id']]);
        ok(array_map('loan_row', $st->fetchAll()));
    }
    case 'all': {
        auth('admin');
        sync_expired();
        ok(array_map('loan_row', db()->query(LOAN_SELECT . ' ORDER BY l.tgl_pinjam DESC, l.id DESC')->fetchAll()));
    }
    case 'get': {
        $s = auth();
        sync_expired();
        ok(loan_row(find_loan_for($s, num('id'))));
    }
    case 'read': {
        $s = auth('user');
        sync_expired();
        $loan = find_loan_for($s, num('id'));
        if ($loan['status'] !== 'Aktif')
            throw new ApiError('Masa peminjaman telah berakhir. Akses baca ditolak.', 403);
        $st = db()->prepare('SELECT isi_ebook FROM books WHERE id=?');
        $st->execute([$loan['book_id']]);
        ok(['judul' => $loan['judul'], 'isi_ebook' => (string)$st->fetchColumn()]);
    }
    default:
        throw new ApiError('Aksi tidak dikenal', 404);
}