<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// 1. Hitung Total Karyawan
$query_karyawan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM karyawan");
$data_karyawan = mysqli_fetch_array($query_karyawan);
$total_karyawan = $data_karyawan['total'];

// 2. Hitung Total Pengeluaran Gaji
$query_gaji = mysqli_query($conn, "SELECT SUM(gaji_bersih) AS total_gaji FROM penggajian");
$data_gaji = mysqli_fetch_array($query_gaji);
$total_pengeluaran = $data_gaji['total_gaji'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="d-flex">

    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100">
        <div class="container py-5">
            <h2 class="mb-4">Statistik</h2>
            
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3" style="border-left: 5px solid #591858 !important;">
                        <div class="card-body">
                            <h6 class="text-muted">Total Karyawan</h6>
                            <h2 class="fw-bold"><?php echo $total_karyawan; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-3" style="border-left: 5px solid #591858 !important;">
                        <div class="card-body">
                            <h6 class="text-muted">Total Pengeluaran Gaji</h6>
                            <h2 class="fw-bold">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">Daftar Pinjaman Aktif</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">No</th>
                                            <th>Nama Karyawan</th>
                                            <th>Total Pinjaman</th>
                                            <th>Cicilan/Bulan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        // Mengambil data pinjaman terbaru
                                        $query_pinjaman = mysqli_query($conn, "SELECT pinjaman.*, karyawan.nama_karyawan 
                                                                              FROM pinjaman 
                                                                              JOIN karyawan ON pinjaman.id_karyawan = karyawan.id_karyawan 
                                                                              WHERE pinjaman.status = 'Aktif'
                                                                              LIMIT 5");
                                        while($p = mysqli_fetch_array($query_pinjaman)) {
                                        ?>
                                        <tr>
                                            <td class="ps-3"><?php echo $no++; ?></td>
                                            <td><?php echo $p['nama_karyawan']; ?></td>
                                            <td>Rp <?php echo number_format($p['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                                            <td>Rp <?php echo number_format($p['cicilan_per_bulan'], 0, ',', '.'); ?></td>
                                            <td><span class="badge bg-success">Aktif</span></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>