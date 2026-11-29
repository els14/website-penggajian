<?php
session_start();
include "config/koneksi.php";

if (isset($_POST['id_karyawan'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $bulan_tahun = $_POST['bulan_tahun'];
    $potongan = $_POST['potongan_pinjaman'];

    // --- FITUR 2: Validasi Duplikasi Gaji ---
    $cek_gaji = mysqli_query($conn, "SELECT * FROM penggajian WHERE id_karyawan = '$id_karyawan' AND bulan_tahun = '$bulan_tahun'");
    if (mysqli_num_rows($cek_gaji) > 0) {
        echo "<script>alert('Error: Karyawan ini sudah menerima gaji pada periode $bulan_tahun!'); window.location='penggajian.php';</script>";
        exit();
    }

    // Ambil data jabatan & gaji pokok
    $query_jabatan = mysqli_query($conn, "SELECT jabatan.gapok, jabatan.tunjangan_makan 
                                         FROM karyawan 
                                         INNER JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan 
                                         WHERE karyawan.id_karyawan = '$id_karyawan'");
    $j = mysqli_fetch_array($query_jabatan);
    $gapok = $j['gapok'];
    $tunjangan = $j['tunjangan_makan'];

    // Hitung gaji bersih
    $gaji_bersih = ($gapok + $tunjangan) - $potongan;

    // Simpan data penggajian
    $simpan = mysqli_query($conn, "INSERT INTO penggajian (id_karyawan, bulan_tahun, potongan_pinjaman, gaji_bersih) 
                                   VALUES ('$id_karyawan', '$bulan_tahun', '$potongan', '$gaji_bersih')");

    if ($simpan) {
        // --- FITUR 3: Cek Status Pinjaman ---
        // Cek berapa kali karyawan ini sudah membayar di tabel penggajian
        $cek_bayar = mysqli_query($conn, "SELECT COUNT(*) as total_bayar FROM penggajian WHERE id_karyawan = '$id_karyawan' AND potongan_pinjaman > 0");
        $dbayar = mysqli_fetch_array($cek_bayar);
        $jumlah_bayar = $dbayar['total_bayar'];

        // Ambil tenor dari tabel pinjaman
        $query_pinjam = mysqli_query($conn, "SELECT tenor FROM pinjaman WHERE id_karyawan = '$id_karyawan' AND status = 'Aktif'");
        if ($p = mysqli_fetch_array($query_pinjam)) {
            if ($jumlah_bayar >= $p['tenor']) {
                // Jika jumlah pembayaran sudah mencapai tenor, set status jadi 'Lunas'
                mysqli_query($conn, "UPDATE pinjaman SET status = 'Lunas' WHERE id_karyawan = '$id_karyawan' AND status = 'Aktif'");
            }
        }

        header("location:penggajian.php");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>