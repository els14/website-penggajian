<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Logika Hapus Pinjaman
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pinjaman WHERE id_pinjaman='$id'");
    header("location:pinjaman.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Pinjaman Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="d-flex">
    
    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100 bg-light">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-primary">Dashboard</a></li>
                            <li class="breadcrumb-item active">Transaksi Pinjaman</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold"><i class="bi bi-cash-stack me-2"></i> Riwayat Pinjaman Karyawan</h4>
                </div>
                <button class="btn btn-success shadow-sm px-4" data-bs-toggle="collapse" data-bs-target="#formPinjaman">
                    <i class="bi bi-plus-circle me-2"></i> Ajukan Pinjaman Baru
                </button>
            </div>

            <div class="collapse mb-4" id="formPinjaman">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="proses_pinjaman.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Karyawan</label>
                                    <select name="id_karyawan" class="form-select" required>
                                        <option value="">-- Pilih Karyawan --</option>
                                        <?php
                                        $sql_k = mysqli_query($conn, "SELECT * FROM karyawan");
                                        while($k = mysqli_fetch_array($sql_k)) {
                                            echo "<option value='$k[id_karyawan]'>$k[nama_karyawan]</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Jumlah Pinjaman (Rp)</label>
                                    <input type="number" name="jumlah_pinjaman" class="form-control" placeholder="0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Tenor (Bulan)</label>
                                    <input type="number" name="tenor" class="form-control" placeholder="Contoh: 12" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Nama Karyawan</th>
                                    <th>Total Pinjaman</th>
                                    <th>Tenor</th>
                                    <th>Cicilan/Bulan</th>
                                    <th>Status</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT pinjaman.*, karyawan.nama_karyawan 
                                                             FROM pinjaman 
                                                             JOIN karyawan ON pinjaman.id_karyawan = karyawan.id_karyawan 
                                                             ORDER BY id_pinjaman DESC");
                                while($d = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td class="ps-4"><?php echo $no++; ?></td>
                                    <td class="fw-bold"><?php echo $d['nama_karyawan']; ?></td>
                                    <td>Rp <?php echo number_format($d['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary px-3"><?php echo $d['tenor']; ?> Bulan</span></td>
                                    <td class="text-primary fw-bold">Rp <?php echo number_format($d['cicilan_per_bulan'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($d['status'] == 'Aktif') ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo $d['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="btn-group shadow-sm">
                                            <a href="?hapus=<?php echo $d['id_pinjaman']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus data pinjaman ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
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