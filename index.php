
<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$daftarKategori = ambilKategori($koneksi);

$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$urutan = $_GET["urutan"] ?? "judul_asc";

$daftarBuku = ambilBuku(
    $koneksi,
    $kategoriTerpilih,
    $kunci
);

$pilihanUrutan = [
    "judul_asc",
    "judul_desc",
    "penulis_asc",
    "tahun_asc",
    "tahun_desc",
    "stok_asc",
    "stok_desc"
];

if (!in_array($urutan, $pilihanUrutan, true)) {
    $urutan = "judul_asc";
}

usort($daftarBuku, function ($a, $b) use ($urutan) {
    switch ($urutan) {
        case "judul_desc":
            return strcasecmp($b["judul"], $a["judul"]);

        case "penulis_asc":
            return strcasecmp($a["penulis"], $b["penulis"]);

        case "tahun_asc":
            return $a["tahun"] <=> $b["tahun"];

        case "tahun_desc":
            return $b["tahun"] <=> $a["tahun"];

        case "stok_asc":
            return $a["stok"] <=> $b["stok"];

        case "stok_desc":
            return $b["stok"] <=> $a["stok"];

        default:
            return strcasecmp($a["judul"], $b["judul"]);
    }
});

$ringkasan = ambilRingkasan($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus Mini</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #eef4fb;
            color: #263445;
        }

        .wadah {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        header {
            background: #1769aa;
            color: white;
            padding: 22px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        header h1 {
            margin: 0 0 8px;
        }

        header p {
            margin: 0;
        }

        nav {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            background: #1769aa;
            color: white;
            padding: 11px 17px;
            border-radius: 6px;
        }

        nav a:hover {
            background: #0e4f86;
        }

        .area-katalog {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            gap: 22px;
            align-items: start;
        }

        .panel-kiri {
            min-width: 0;
        }

        .panel-samping {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        h2 {
            font-size: 20px;
            color: #1769aa;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .panel-pencarian {
            background: #f4f8fc;
            border: 1px solid #dce8f5;
            border-radius: 9px;
            padding: 18px;
        }

        .panel-pencarian h2 {
            margin-bottom: 17px;
        }

        .form-cari {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .form-cari label {
            font-weight: bold;
            font-size: 14px;
        }

        .form-cari input,
        .form-cari select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        button {
            border: none;
            background: #1769aa;
            color: white;
            padding: 11px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #0e4f86;
        }

        .reset {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #e2e8f0;
            color: #334155;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .panel-ringkasan {
            background: #f4f8fc;
            border: 1px solid #dce8f5;
            border-radius: 9px;
            padding: 18px;
        }

        .panel-ringkasan h2 {
            margin-bottom: 15px;
        }

        .kartu-ringkasan {
            background: #e5f1fc;
            border: 1px solid #c5def5;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .kartu-ringkasan:last-child {
            margin-bottom: 0;
        }

        .kartu-ringkasan h3 {
            margin: 0 0 8px;
            color: #315c80;
            font-size: 14px;
        }

        .kartu-ringkasan p {
            margin: 0;
            font-size: 27px;
            font-weight: bold;
            color: #1769aa;
        }

        .pembungkus-tabel {
            overflow-x: auto;
            border: 1px solid #dce5ee;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #1769aa;
            color: white;
            padding: 13px 10px;
            text-align: left;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:nth-child(even) {
            background: #f3f8fd;
        }

        tr:hover {
            background: #e6f2fc;
        }

        .kosong {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        footer {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            body {
                padding: 12px;
            }

            .area-katalog {
                grid-template-columns: 1fr;
            }

            .panel-samping {
                grid-row: 1;
            }
        }
    </style>
</head>

<body>

<div class="wadah">

    <header>
        <h1>Perpus Mini</h1>
        <p>Sistem Informasi Perpustakaan Sederhana</p>
    </header>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="tambah.php">Tambah Buku</a>
        <a href="logout.php">Keluar</a>
    </nav>

    <div class="area-katalog">

        <main class="panel-kiri">

            <h2>Daftar Katalog Buku</h2>

            <div class="pembungkus-tabel">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($daftarBuku) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftarBuku as $buku): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($buku["judul"]) ?></td>
                                    <td><?= htmlspecialchars($buku["penulis"]) ?></td>
                                    <td><?= htmlspecialchars($buku["kategori"]) ?></td>
                                    <td><?= (int) $buku["tahun"] ?></td>
                                    <td><?= (int) $buku["stok"] ?></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="kosong">
                                    Buku tidak ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>

        <aside class="panel-samping">

            <section class="panel-pencarian">

                <h2>Cari Buku</h2>

                <form method="GET" action="index.php" class="form-cari">

                    <label for="cari">Judul atau Penulis</label>
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        placeholder="Masukkan kata kunci..."
                        value="<?= htmlspecialchars($kunci) ?>"
                    >

                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori">
                        <option value="0">Semua Kategori</option>

                        <?php foreach ($daftarKategori as $id => $nama): ?>
                            <option
                                value="<?= (int) $id ?>"
                                <?= $kategoriTerpilih === (int) $id ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($nama) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <label for="urutan">Urutkan Buku</label>
                    <select name="urutan" id="urutan">
                        <option value="judul_asc" <?= $urutan === "judul_asc" ? "selected" : "" ?>>
                            Judul A-Z
                        </option>

                        <option value="judul_desc" <?= $urutan === "judul_desc" ? "selected" : "" ?>>
                            Judul Z-A
                        </option>

                        <option value="penulis_asc" <?= $urutan === "penulis_asc" ? "selected" : "" ?>>
                            Nama Penulis
                        </option>

                        <option value="tahun_asc" <?= $urutan === "tahun_asc" ? "selected" : "" ?>>
                            Tahun Terlama
                        </option>

                        <option value="tahun_desc" <?= $urutan === "tahun_desc" ? "selected" : "" ?>>
                            Tahun Terbaru
                        </option>

                        <option value="stok_asc" <?= $urutan === "stok_asc" ? "selected" : "" ?>>
                            Stok Terendah
                        </option>

                        <option value="stok_desc" <?= $urutan === "stok_desc" ? "selected" : "" ?>>
                            Stok Tertinggi
                        </option>
                    </select>

                    <button type="submit">Terapkan</button>

                    <a href="index.php" class="reset">Reset Pencarian</a>

                </form>

            </section>

            <section class="panel-ringkasan">

                <h2>Ringkasan Perpustakaan</h2>

                <div class="kartu-ringkasan">
                    <h3>Total Judul Buku</h3>
                    <p><?= (int) $ringkasan["judul"] ?></p>
                </div>

                <div class="kartu-ringkasan">
                    <h3>Total Stok Buku</h3>
                    <p><?= (int) $ringkasan["stok"] ?></p>
                </div>

            </section>

        </aside>

    </div>

    <footer>
        Perpus Mini - Praktikum 07, Pemrograman Web Native
        <br>
        <?= date("d-m-Y") ?>
    </footer>

</div>

</body>
</html>
