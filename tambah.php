
<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$daftarKategori = ambilKategori($koneksi);
$error = "";

$judul = "";
$penulis = "";
$kategoriId = 0;
$tahun = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategoriId = (int) ($_POST["kategori_id"] ?? 0);
    $tahun = trim($_POST["tahun"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if (
        $judul === "" ||
        $penulis === "" ||
        $kategoriId <= 0 ||
        $tahun === "" ||
        $stok === ""
    ) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!isset($daftarKategori[$kategoriId])) {
        $error = "Kategori buku tidak valid.";
    } elseif (
        !ctype_digit($tahun) ||
        (int) $tahun < 1 ||
        (int) $tahun > 32767
    ) {
        $error = "Tahun buku tidak valid.";
    } elseif (!ctype_digit($stok)) {
        $error = "Stok harus berupa angka nol atau lebih.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO buku (judul, penulis, kategori_id, tahun, stok)
             VALUES (?, ?, ?, ?, ?)"
        );

        $tahunAngka = (int) $tahun;
        $stokAngka = (int) $stok;

        mysqli_stmt_bind_param(
            $stmt,
            "ssiii",
            $judul,
            $penulis,
            $kategoriId,
            $tahunAngka,
            $stokAngka
        );

        mysqli_stmt_execute($stmt);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Buku - Perpus Mini</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .wadah {
            max-width: 850px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        header {
            padding-bottom: 15px;
            margin-bottom: 25px;
            border-bottom: 2px solid #e2e8f0;
        }

        header h1 {
            margin: 0 0 10px;
            color: #1d4ed8;
        }

        nav {
            margin-top: 15px;
        }

        nav a {
            display: inline-block;
            padding: 9px 14px;
            margin-right: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        nav a:hover {
            background: #1e40af;
        }

        h2 {
            color: #1e293b;
            font-size: 21px;
        }

        .form-buku {
            max-width: 600px;
        }

        .form-buku label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-buku input,
        .form-buku select {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-buku input:focus,
        .form-buku select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }

        .tombol {
            display: inline-block;
            padding: 11px 17px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .tombol:hover {
            background: #1e40af;
        }

        .batal {
            background: #64748b;
            margin-left: 5px;
        }

        .batal:hover {
            background: #475569;
        }

        .pesan-error {
            margin-bottom: 18px;
            padding: 12px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 6px;
            color: #b91c1c;
        }

        .kaki {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .wadah {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="wadah">

    <header>
        <h1>Perpus Mini</h1>

        <p>
            Selamat datang,
            <strong>
                <?= htmlspecialchars($_SESSION["nama"] ?? "Pengguna") ?>
            </strong>
        </p>

        <nav>
            <a href="index.php">Katalog Buku</a>
            <a href="tambah.php">Tambah Buku</a>
            <a href="logout.php">Keluar</a>
        </nav>
    </header>

    <main>

        <h2>Tambah Data Buku</h2>

        <p>Silakan isi formulir berikut untuk menambahkan buku baru.</p>

        <?php if ($error !== ""): ?>
            <div class="pesan-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="tambah.php" class="form-buku">

            <label for="judul">Judul Buku</label>
            <input
                type="text"
                id="judul"
                name="judul"
                placeholder="Masukkan judul buku"
                value="<?= htmlspecialchars($judul) ?>"
                required
            >

            <label for="penulis">Nama Penulis</label>
            <input
                type="text"
                id="penulis"
                name="penulis"
                placeholder="Masukkan nama penulis"
                value="<?= htmlspecialchars($penulis) ?>"
                required
            >

            <label for="kategori_id">Kategori Buku</label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">Pilih Kategori</option>

                <?php foreach ($daftarKategori as $id => $nama): ?>
                    <option
                        value="<?= (int) $id ?>"
                        <?= $kategoriId === (int) $id ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($nama) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="tahun">Tahun Terbit</label>
            <input
                type="number"
                id="tahun"
                name="tahun"
                placeholder="Contoh: 2020"
                min="1"
                max="32767"
                value="<?= htmlspecialchars($tahun) ?>"
                required
            >

            <label for="stok">Jumlah Stok</label>
            <input
                type="number"
                id="stok"
                name="stok"
                placeholder="Masukkan jumlah stok"
                min="0"
                value="<?= htmlspecialchars($stok) ?>"
                required
            >

            <button type="submit" class="tombol">
                Simpan Buku
            </button>

            <a href="index.php" class="tombol batal">
                Kembali
            </a>

        </form>

    </main>

    <footer class="kaki">
        <p>Perpus Mini - Praktikum 07, Pemrograman Web Native</p>
        <p>Tanggal server: <?= date("d-m-Y") ?></p>
    </footer>

</div>

</body>
</html>
