<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Logika Hapus Laporan jika diperlukan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM penggajian WHERE id_penggajian='$id'");
    header("location:laporan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses & Laporan Rekapitulasi Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .main-content { min-height: 100vh; }
        .table thead { background-color: #f1f3f5; color: #495057; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .btn-orange { background-color: #f39c12; color: white; border: none; font-size: 0.8rem; }
        .btn-orange:hover { background-color: #e67e22; color: white; }
        .btn-link-danger { color: #dc3545; text-decoration: none; font-size: 0.8rem; }
        .btn-link-danger:hover { text-decoration: underline; }
    </style>
</head>
<body class="d-flex">
    
    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100 p-5">
        <div class="container-fluid">
            <div class="mb-4">
                <h3 class="fw-bold">Proses & Laporan Rekapitulasi Gaji</h3>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3">No</th>
                                    <th>Bulan/Tahun</th>
                                    <th>NIK</th>
                                    <th>Nama Karyawan</th>
                                    <th>Potongan Pinjaman</th>
                                    <th>Gaji Bersih</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // Query mengambil data gabungan dari tabel penggajian dan karyawan
                                $sql = "SELECT p.*, k.nama_karyawan, k.nik 
                                        FROM penggajian p
                                        JOIN karyawan k ON p.id_karyawan = k.id_karyawan
                                        ORDER BY p.id_penggajian DESC";
                                $query = mysqli_query($conn, $sql);
                                
                                while($d = mysqli_fetch_array($query)) {
                                ?>
                                <tr class="border-bottom">
                                    <td class="ps-4 text-secondary"><?php echo $no++; ?></td>
                                    <td><?php echo $d['bulan_tahun']; ?></td>
                                    <td class="text-secondary"><?php echo $d['nik']; ?></td>
                                    <td class="fw-medium"><?php echo $d['nama_karyawan']; ?></td>
                                    <td class="text-secondary">Rp <?php echo number_format($d['potongan_pinjaman'], 0, ',', '.'); ?></td>
                                    <td class="text-success fw-bold">Rp <?php echo number_format($d['gaji_bersih'], 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <a href="cetak_slip.php?id=<?php echo $d['id_penggajian']; ?>" target="_blank" class="btn btn-orange btn-sm px-3 mb-1">
                                            Cetak Slip
                                        </a>
                                        <br>
                                        <a href="?hapus=<?php echo $d['id_penggajian']; ?>" class="btn-link-danger" onclick="return confirm('Hapus riwayat gaji ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>