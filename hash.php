<?php
require "koneksi.php";

$username = "admin";
$nama = "Admin";
$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($koneksi, "
    INSERT INTO pengguna (username, nama, sandi, peran)
    VALUES (?, ?, ?, 'admin')
    ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    sandi = VALUES(sandi),
    peran = 'admin'
");

mysqli_stmt_bind_param($stmt, "sss", $username, $nama, $hash);
mysqli_stmt_execute($stmt);

echo "Akun admin berhasil dibuat atau diperbarui.";
?>