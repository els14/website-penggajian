<?php
session_start();
include "config/koneksi.php";

if (isset($_POST['id_karyawan'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $jumlah_pinjaman = $_POST['jumlah_pinjaman'];
    $tenor = $_POST['tenor'];

    // Hitung cicilan per bulan
    $cicilan = $jumlah_pinjaman / $tenor;

    // Status default adalah 'Aktif' sesuai ENUM di database
    $sql = "INSERT INTO pinjaman (id_karyawan, jumlah_pinjaman, tenor, cicilan_per_bulan, status) 
            VALUES ('$id_karyawan', '$jumlah_pinjaman', '$tenor', '$cicilan', 'Aktif')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pinjaman berhasil diajukan!'); window.location='pinjaman.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>