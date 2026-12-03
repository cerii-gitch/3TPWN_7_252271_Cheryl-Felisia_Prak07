<aside class="sidebar">

    <h2>Cari buku</h2>

    <form action="index.php" method="get" class="form-cari">
        <label for="cari">Judul atau penulis</label>

        <input
            type="text"
            id="cari"
            name="cari"
            value="<?= htmlspecialchars($kunci ?? '') ?>"
        >

        <button type="submit">Cari</button>
    </form>

    <h2>Kategori</h2>

    <ul class="daftar-kategori">
        <li>
            <a href="index.php"
               class="<?= $kategoriTerpilih === 0 ? 'aktif' : '' ?>">
                Semua kategori
            </a>
        </li>

        <?php foreach ($kategori as $id => $nama): ?>
            <li>
                <a
                    href="index.php?kategori=<?= $id ?>"
                    class="<?= $kategoriTerpilih === $id ? 'aktif' : '' ?>"
                >
                    <?= htmlspecialchars($nama) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Ringkasan</h2>

    <ul class="ringkasan">
        <li>
            <span>Judul terdaftar</span>
            <strong><?= $ringkas["judul"] ?></strong>
        </li>

        <li>
            <span>Total stok</span>
            <strong><?= $ringkas["stok"] ?></strong>
        </li>
    </ul>

</aside>