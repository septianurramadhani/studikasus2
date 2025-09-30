<?php
// 1. Variabel Data Transaksi
$namaPelanggan = "Budi Santoso";
$judulBuku = "Dasar-Dasar Pemrograman Web";
$jumlahBuku = 2;
$hargaSatuan = 85000;
$isMember = true; // true = member, false = bukan member

// 2. Fungsi
function hitungTotalAwal($jumlah, $hargaSatuan) {
    return $jumlah * $hargaSatuan;
}

function hitungDiskon($totalAwal, $isMember) {
    if ($isMember) {
        return $totalAwal * 0.1; // diskon 10%
    }
    return 0;
}

function hitungTotalBayar($totalAwal, $diskon) {
    return $totalAwal - $diskon;
}

function cetakStruk($nama, $judul, $jumlah, $hargaSatuan, $totalAwal, $diskon, $totalBayar, $isMember) {
    echo "===== STRUK PEMBELIAN =====<br>";
    echo "Nama Pelanggan : $nama<br>";
    echo "Judul Buku     : $judul<br>";
    echo "Jumlah Buku    : $jumlah<br>";
    echo "Harga Satuan   : Rp " . number_format($hargaSatuan, 0, ',', '.') . "<br>";
    echo "-----------------------------<br>";
    echo "Total Awal     : Rp " . number_format($totalAwal, 0, ',', '.') . "<br>";
    if ($isMember) {
        echo "Diskon (10%)   : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
    } else {
        echo "Diskon         : Rp 0<br>";
    }
    echo "-----------------------------<br>";
    echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "<br>";
    echo "=============================";
}

// 3. Proses Perhitungan
$totalAwal = hitungTotalAwal($jumlahBuku, $hargaSatuan);
$diskon = hitungDiskon($totalAwal, $isMember);
$totalBayar = hitungTotalBayar($totalAwal, $diskon);

// 4. Cetak Struk
cetakStruk($namaPelanggan, $judulBuku, $jumlahBuku, $hargaSatuan, $totalAwal, $diskon, $totalBayar, $isMember);
?>
