<?php
require_once __DIR__ . '/bootstrap.php';
$n = db()->query('SELECT COUNT(*) FROM books')->fetchColumn();
ok(['pesan' => 'API dan database terhubung', 'jumlah_buku' => (int)$n]);