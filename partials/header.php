<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">

    <a class="brand" href="index.php">
        <?= 'NAMA_APLIKASI' ?>
    </a>

    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="tambah.php">Tambah Buku</a>

        <span class="akun">
            <?= htmlspecialchars($_SESSION["nama"] ?? "") ?>
            &middot;
            <a href="logout.php">Keluar</a>
        </span>
    </nav>

</header>