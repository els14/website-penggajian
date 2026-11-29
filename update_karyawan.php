<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Ambil ID dari URL
$id = $_GET['id'];
$query_edit = mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
$d = mysqli_fetch_array($query_edit); // Menggunakan variabel $d agar sesuai dengan input di bawah

// Logika Update Data
if (isset($_POST['update'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_karyawan']);
    $id_jabatan = $_POST['id_jabatan'];
    $tgl_masuk = $_POST['tgl_masuk'];

    $update = mysqli_query($conn, "UPDATE karyawan SET 
                nik='$nik', 
                nama_karyawan='$nama', 
                id_jabatan='$id_jabatan', 
                tgl_masuk='$tgl_masuk' 
                WHERE id_karyawan='$id'");

    if ($update) {
        header("location:karyawan.php");
        exit();
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .text-purple { color: #591858 !important; }
        .btn-purple { background-color: #591858; color: white; border: none; }
        .btn-purple:hover { background-color: #451244; color: white; }
    </style>
</head>
<body class="d-flex bg-light">

    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100">
        <div class="container py-5">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-purple">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="karyawan.php" class="text-decoration-none text-purple">Karyawan</a></li>
                    <li class="breadcrumb-item active">Edit Karyawan</li>
                </ol>
            </nav>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="fw-bold mb-0 text-purple"><i class="bi bi-pencil-square me-2"></i> Edit Data Karyawan</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">NIK</label>
                                        <input type="text" name="nik" class="form-control" value="<?php echo $d['nik']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Nama Lengkap</label>
                                        <input type="text" name="nama_karyawan" class="form-control" value="<?php echo $d['nama_karyawan']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Jabatan</label>
                                        <select name="id_jabatan" class="form-select" required>
                                            <option value="">-- Pilih Jabatan --</option>
                                            <?php
                                            $sql_j = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");
                                            while ($j = mysqli_fetch_array($sql_j)) {
                                                $selected = ($j['id_jabatan'] == $d['id_jabatan']) ? "selected" : "";
                                                echo "<option value='".$j['id_jabatan']."' $selected>".$j['nama_jabatan']."</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Tanggal Masuk</label>
                                        <input type="date" name="tgl_masuk" class="form-control" value="<?php echo $d['tgl_masuk']; ?>" required>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                    <a href="karyawan.php" class="btn btn-light px-4">Batal</a>
                                    <button type="submit" name="update" class="btn btn-purple px-4 shadow-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>