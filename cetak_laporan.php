<?php
include "config/koneksi.php";
$periode = $_GET['bulan_tahun'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Laporan - <?php echo $periode; ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENGGAJIAN KARYAWAN</h2>
        <p>Periode: <?php echo $periode; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_pengeluaran = 0;
            // Query JOIN antara penggajian dan karyawan
            $query = mysqli_query($conn, "SELECT penggajian.*, karyawan.nama_karyawan, karyawan.nik 
                                         FROM penggajian 
                                         JOIN karyawan ON penggajian.id_karyawan = karyawan.id_karyawan 
                                         WHERE penggajian.bulan_tahun = '$periode'");
            
            while($row = mysqli_fetch_array($query)) {
                $total_pengeluaran += $row['gaji_bersih'];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nik']; ?></td>
                <td><?php echo $row['nama_karyawan']; ?></td>
                <td>Rp <?php echo number_format($row['potongan_pinjaman'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($row['gaji_bersih'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align: right;">Total Pengeluaran Gaji:</th>
                <th>Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>

    <script>
        // Otomatis memicu dialog print saat halaman dimuat
        window.print();
    </script>
</body>
</html>