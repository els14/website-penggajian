<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Ambil ID dari parameter URL
$id = $_GET['id'];

// Query data lengkap gaji, karyawan, dan jabatan
$sql = "SELECT p.*, k.nama_karyawan, k.nik, j.nama_jabatan, j.gapok, j.tunjangan_makan 
        FROM penggajian p
        JOIN karyawan k ON p.id_karyawan = k.id_karyawan
        JOIN jabatan j ON k.id_jabatan = j.id_jabatan
        WHERE p.id_penggajian = '$id'";
$query = mysqli_query($conn, $sql);
$d = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - <?php echo $d['nama_karyawan']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.6; }
        .slip-box { width: 500px; margin: 20px auto; border: 1px solid #000; padding: 20px; }
        .header { text-align: center; border-bottom: 2px double #000; padding-bottom: 10px; margin-bottom: 15px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total { border-top: 1px solid #000; margin-top: 10px; padding-top: 5px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="text-align:center; margin-top:20px;">
        <button onclick="window.print()">Cetak Slip</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <div class="slip-box">
        <div class="header">
            <h2 style="margin:0;">PENGGAJIAN</h2>
            <p style="margin:0;">Slip Gaji Karyawan - Periode <?php echo $d['bulan_tahun']; ?></p>
        </div>

        <table>
            <tr><td>NIK</td><td>: <?php echo $d['nik']; ?></td></tr>
            <tr><td>Nama</td><td>: <?php echo $d['nama_karyawan']; ?></td></tr>
            <tr><td>Jabatan</td><td>: <?php echo $d['nama_jabatan']; ?></td></tr>
        </table>

        <h4 style="border-bottom: 1px solid #eee; margin-top: 15px;">Penghasilan</h4>
        <div class="row"><span>Gaji Pokok</span><span>Rp <?php echo number_format($d['gapok'], 0, ',', '.'); ?></span></div>
        <div class="row"><span>Tunjangan Makan</span><span>Rp <?php echo number_format($d['tunjangan_makan'], 0, ',', '.'); ?></span></div>

        <h4 style="border-bottom: 1px solid #eee; margin-top: 15px;">Potongan</h4>
        <div class="row"><span>Potongan Pinjaman</span><span style="color:red;">- Rp <?php echo number_format($d['potongan_pinjaman'], 0, ',', '.'); ?></span></div>

        <div class="row total">
            <span>TOTAL GAJI BERSIH</span>
            <span style="color:green;">Rp <?php echo number_format($d['gaji_bersih'], 0, ',', '.'); ?></span>
        </div>

        <div class="footer">
            <p>Dicetak pada: <?php echo date('d-m-Y H:i'); ?><br><br><br><br>( Administrator )</p>
        </div>
    </div>

    <script>
        // Otomatis membuka dialog cetak saat halaman terbuka
        window.onload = function() { window.print(); }
    </script>
</body>
</html>