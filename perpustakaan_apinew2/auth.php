<?php
require_once __DIR__ . '/bootstrap.php';

switch (action()) {
    case 'register': {
        $nama = str('nama'); $hp = str('no_hp'); $email = str('email'); $pass = str('password');
        if ($nama === '' || $hp === '' || $email === '' || $pass === '') throw new ApiError('Semua data wajib diisi');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new ApiError('Format email tidak valid');
        if (!ctype_digit($hp) || strlen($hp) < 9) throw new ApiError('Nomor HP tidak valid');
        if (strlen($pass) < 6) throw new ApiError('Password minimal 6 karakter');
        $st = db()->prepare('SELECT 1 FROM users WHERE LOWER(email)=LOWER(?)');
        $st->execute([$email]);
        if ($st->fetchColumn()) throw new ApiError('Email sudah terdaftar');
        $st = db()->prepare('INSERT INTO users(nama,no_hp,email,password) VALUES (?,?,?,?)');
        $st->execute([$nama, $hp, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        ok();
    }
    case 'login': {
        $st = db()->prepare('SELECT * FROM users WHERE LOWER(email)=LOWER(?)');
        $st->execute([str('email')]);
        $u = $st->fetch();
        if (!$u || !password_verify(str('password'), $u['password']))
            throw new ApiError('Email atau password salah');
        login_session('user', (int)$u['id']);
        ok([
            'user' => ['id' => (int)$u['id'], 'nama' => $u['nama'], 'no_hp' => $u['no_hp'], 'email' => $u['email']],
        ]);
    }
    case 'admin_login': {
        $st = db()->prepare('SELECT * FROM admins WHERE username=?');
        $st->execute([str('username')]);
        $a = $st->fetch();
        if (!$a || !password_verify(str('password'), $a['password']))
            throw new ApiError('Username atau password admin salah');
        login_session('admin', (int)$a['id']);
        ok(['role' => 'admin']);
    }
    case 'me': {
        $s = auth('user');
        $st = db()->prepare('SELECT id,nama,no_hp,email FROM users WHERE id=?');
        $st->execute([$s['id']]);
        $u = $st->fetch();
        if (!$u) throw new ApiError('Akun tidak ditemukan', 404);
        ok(['id' => (int)$u['id'], 'nama' => $u['nama'], 'no_hp' => $u['no_hp'], 'email' => $u['email']]);
    }
    case 'update_profile': {
        $s = auth('user');
        $nama = str('nama'); $hp = str('no_hp'); $email = str('email');
        if ($nama === '' || $hp === '' || $email === '') throw new ApiError('Nama, nomor HP, dan email wajib diisi');
        if (mb_strlen($nama) > 100) throw new ApiError('Nama maksimal 100 karakter');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new ApiError('Format email tidak valid');
        if (!ctype_digit($hp) || strlen($hp) < 9 || strlen($hp) > 20) throw new ApiError('Nomor HP tidak valid');
        $st = db()->prepare('SELECT 1 FROM users WHERE LOWER(email)=LOWER(?) AND id<>?');
        $st->execute([$email, $s['id']]);
        if ($st->fetchColumn()) throw new ApiError('Email sudah dipakai akun lain');
        db()->prepare('UPDATE users SET nama=?, no_hp=?, email=? WHERE id=?')->execute([$nama, $hp, $email, $s['id']]);
        ok(['id' => $s['id'], 'nama' => $nama, 'no_hp' => $hp, 'email' => $email]);
    }
    case 'logout': {
        logout_session();
        ok();
    }
    default:
        throw new ApiError('Aksi tidak dikenal', 404);
}
