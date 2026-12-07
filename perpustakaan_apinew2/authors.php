<?php
require_once __DIR__ . '/bootstrap.php';

function author_rows(string $where = '', array $args = []): array {
    $st = db()->prepare("SELECT a.id, a.nama,
            (SELECT COUNT(*) FROM books b WHERE b.author_id=a.id AND b.arsip=0) AS jumlah_buku
        FROM authors a $where ORDER BY a.nama");
    $st->execute($args);
    return array_map(fn($r) => ['id' => (int)$r['id'], 'nama' => $r['nama'], 'jumlah_buku' => (int)$r['jumlah_buku']],
        $st->fetchAll());
}

const HAS_BOOK = 'EXISTS (SELECT 1 FROM books b WHERE b.author_id=a.id AND b.arsip=0)';

switch (action()) {
    case 'list': {
        auth();
        $q = str('q');
        if ($q === '') ok(author_rows('WHERE ' . HAS_BOOK));
        ok(author_rows('WHERE ' . HAS_BOOK . ' AND a.nama LIKE ?', ['%' . $q . '%']));
    }
    case 'get': {
        auth();
        $rows = author_rows('WHERE a.id=?', [num('id')]);
        if (!$rows) throw new ApiError('Penulis tidak ditemukan', 404);
        ok($rows[0]);
    }
    default:
        throw new ApiError('Aksi tidak dikenal', 404);
}
