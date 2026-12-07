<?php
require_once __DIR__ . '/bootstrap.php';

const BOOK_SELECT = "SELECT b.id,b.cover_path,b.judul,b.author_id,a.nama AS author_nama,b.sinopsis,b.isbn,
        b.halaman,b.penerbit,b.edisi,b.isi_ebook,b.stok
    FROM books b JOIN authors a ON a.id=b.author_id";

function save_cover(string $b64): string {
    $bin = base64_decode($b64, true);
    if ($bin === false || strlen($bin) > 5 * 1024 * 1024) throw new ApiError('Berkas cover tidak valid');
    $info = @getimagesizefromstring($bin);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true))
        throw new ApiError('Cover harus berupa gambar JPG atau PNG');
    $ext = $info[2] === IMAGETYPE_PNG ? 'png' : 'jpg';
    $dir = __DIR__ . '/uploads/covers';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = 'cover_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (file_put_contents("$dir/$name", $bin) === false) throw new ApiError('Gagal menyimpan cover', 500);
    return "uploads/covers/$name";
}

function validate_book(): array {
    $d = [
        'judul' => str('judul'), 'author_nama' => str('author_nama'), 'sinopsis' => str('sinopsis'),
        'isbn' => str('isbn'), 'halaman' => num('halaman'), 'penerbit' => str('penerbit'), 'edisi' => str('edisi'),
        'stok' => num('stok', -1), 'isi_ebook' => (string)(input()['isi_ebook'] ?? ''),
    ];
    if ($d['judul'] === '') throw new ApiError('Judul wajib diisi');
    if ($d['author_nama'] === '') throw new ApiError('Nama penulis wajib diisi');
    if ($d['isbn'] === '') throw new ApiError('ISBN wajib diisi');
    if ($d['halaman'] <= 0) throw new ApiError('Jumlah halaman harus lebih dari 0');
    if ($d['penerbit'] === '') throw new ApiError('Penerbit wajib diisi');
    if (mb_strlen($d['edisi']) > 50) throw new ApiError('Edisi maksimal 50 karakter');
    if ($d['stok'] < 0) throw new ApiError('Stok tidak boleh negatif');
    if (trim($d['isi_ebook']) === '') throw new ApiError('Isi/berkas ebook wajib diisi');
    return $d;
}

switch (action()) {
    case 'list': {
        auth();
        $where = 'b.arsip=0'; $args = [];
        if (num('author_id') > 0) { $where .= ' AND b.author_id=?'; $args[] = num('author_id'); }
        if (str('q') !== '') {
            $where .= ' AND (b.judul LIKE ? OR a.nama LIKE ?)';
            $args[] = '%' . str('q') . '%'; $args[] = '%' . str('q') . '%';
        }
        $st = db()->prepare(BOOK_SELECT . " WHERE $where ORDER BY b.judul");
        $st->execute($args);
        ok(array_map('book_row', $st->fetchAll()));
    }
    case 'get': {
        $s = auth();
        $st = db()->prepare(BOOK_SELECT . ' WHERE b.id=?');
        $st->execute([num('id')]);
        $r = $st->fetch();
        if (!$r) throw new ApiError('Ebook tidak ditemukan', 404);
        ok(book_row($r, $s['role'] === 'admin' && num('with_content') === 1));
    }
    case 'insert': {
        auth('admin');
        $d = validate_book();
        $cover = str('cover_base64') !== '' ? save_cover(str('cover_base64')) : '';
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $authorId = find_or_create_author($d['author_nama']);
            $pdo->prepare('INSERT INTO books(cover_path,judul,author_id,sinopsis,isbn,halaman,penerbit,edisi,isi_ebook,stok)
                           VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$cover, $d['judul'], $authorId, $d['sinopsis'], $d['isbn'], $d['halaman'],
                           $d['penerbit'], $d['edisi'], $d['isi_ebook'], $d['stok']]);
            $pdo->commit();
        } catch (Throwable $e) { //untuk bagian dari penangan error $e laporan yang menyimpan kesalahan
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        ok();
    }
    case 'update': {
        auth('admin');
        $d = validate_book();
        $id = num('id');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $authorId = find_or_create_author($d['author_nama']);
            $set = 'judul=?,author_id=?,sinopsis=?,isbn=?,halaman=?,penerbit=?,edisi=?,isi_ebook=?,stok=?';
            $args = [$d['judul'], $authorId, $d['sinopsis'], $d['isbn'], $d['halaman'],
                     $d['penerbit'], $d['edisi'], $d['isi_ebook'], $d['stok']];
            if (str('cover_base64') !== '') { $set .= ',cover_path=?'; $args[] = save_cover(str('cover_base64')); }
            $args[] = $id;
            $pdo->prepare("UPDATE books SET $set WHERE id=?")->execute($args);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        ok();
    }
    case 'archive': {
        auth('admin');
        sync_expired();
        $id = num('id');
        $st = db()->prepare("SELECT COUNT(*) FROM loans WHERE book_id=? AND status='Aktif'");
        $st->execute([$id]);
        $active = (int)$st->fetchColumn();
        if ($active > 0)
            throw new ApiError("Ebook masih dipinjam $active pengunjung. Penghapusan ditolak selama peminjaman aktif.");
        db()->prepare('UPDATE books SET arsip=1 WHERE id=?')->execute([$id]);
        ok();
    }
    default:
        throw new ApiError('Aksi tidak dikenal', 404);
}
