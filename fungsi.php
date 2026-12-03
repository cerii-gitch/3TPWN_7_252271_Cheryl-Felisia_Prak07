<?php

function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT id, nama FROM kategori ORDER BY nama"
    );

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(
    mysqli $koneksi,
    int $kategoriId = 0,
    string $kunci = ""
): array {

    $pola = "%" . $kunci . "%";

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok,
                   k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
            AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY b.judul";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiss",
        $kategoriId,
        $kategoriId,
        $pola,
        $pola
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul,
                COALESCE(SUM(stok), 0) AS stok
         FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}