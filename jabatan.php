<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// 1. Logika Simpan Data
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jabatan']);
    $gapok = $_POST['gapok'];
    $tunjangan = $_POST['tunjangan'];

    if ($gapok < 0 || $tunjangan < 0) {
        echo "<script>alert('Gaji tidak boleh minus!'); window.location='jabatan.php';</script>";
    } else {
        $query = "INSERT INTO jabatan (nama_jabatan, gapok, tunjangan_makan) VALUES ('$nama', '$gapok', '$tunjangan')";
        mysqli_query($conn, $query);
        header("location:jabatan.php");
        exit();
    }
}

// 2. Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM jabatan WHERE id_jabatan='$id'");
    header("location:jabatan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Data Jabatan</title>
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
                            <li class="breadcrumb-item active">Master Data</li>
                            <li class="breadcrumb-item active">Jabatan</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold"><i class="bi bi-briefcase me-2"></i> Master Data Jabatan</h4>
                </div>
                <button class="btn btn-success shadow-sm px-4" data-bs-toggle="collapse" data-bs-target="#formJabatan">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Jabatan Baru
                </button>
            </div>

            <div class="collapse mb-4" id="formJabatan">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Nama Jabatan</label>
                                    <input type="text" name="nama_jabatan" class="form-control" placeholder="Contoh: Staff IT" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Gaji Pokok (Rp)</label>
                                    <input type="number" name="gapok" class="form-control" placeholder="0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Tunjangan Makan (Rp)</label>
                                    <input type="number" name="tunjangan" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Jabatan</button>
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
                                    <th>Nama Jabatan</th>
                                    <th>Gaji Pokok</th>
                                    <th>Tunjangan Makan</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY id_jabatan DESC");
                                while ($r = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td class="ps-4"><?php echo $no++; ?></td>
                                    <td class="fw-bold"><?php echo $r['nama_jabatan']; ?></td>
                                    <td class="text-success">
                                        Rp <?php echo number_format($r['gapok'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-primary">
                                        Rp <?php echo number_format($r['tunjangan_makan'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="btn-group shadow-sm">
                                            <a href="update_jabatan.php?id=<?php echo $r['id_jabatan']; ?>" class="btn btn-outline-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="?hapus=<?php echo $r['id_jabatan']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus data jabatan ini?')">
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