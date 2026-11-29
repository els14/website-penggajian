<?php
session_start();
include "config/koneksi.php"; 

// Cek login jika perlu
if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// 1. Logika Simpan Data Karyawan
if (isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_karyawan']);
    $id_jabatan = $_POST['id_jabatan'];
    $tgl_masuk = $_POST['tgl_masuk'];

    $query = "INSERT INTO karyawan (nik, nama_karyawan, id_jabatan, tgl_masuk) 
              VALUES ('$nik', '$nama', '$id_jabatan', '$tgl_masuk')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
        header("location:karyawan.php?pesan=berhasil");
        exit();
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
    }
}

// 2. Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM karyawan WHERE id_karyawan='$id'");
    header("location:karyawan.php?pesan=hapus");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .text-purple { color: #591858 !important; }
        .btn-purple { background-color: #591858; color: white; border: none; }
        .btn-purple:hover { background-color: #451244; color: white; }
        /* Agar layout sejajar dengan sidebar */
        .main-content { min-height: 100vh; padding-left: 20px; } 
    </style>
</head>
<body class="d-flex">

    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold"><i class="bi bi-people me-2 text-purple"></i> Master Data Karyawan</h4>
                </div>
                <a href="index.php" class="btn btn-outline-secondary btn-sm shadow-sm">Back</a>
            </div>

            <div class="card mb-4 border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold small">NIK</label>
                                <input type="text" name="nik" class="form-control bg-light border-0" placeholder="Nomor Induk" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Nama Lengkap</label>
                                <input type="text" name="nama_karyawan" class="form-control bg-light border-0" placeholder="Nama karyawan" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small">Jabatan</label>
                                <select name="id_jabatan" class="form-select bg-light border-0" required>
                                    <option value="">-- Pilih --</option>
                                    <?php
                                    $sql_j = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");
                                    while ($j = mysqli_fetch_array($sql_j)) {
                                        echo "<option value='".$j['id_jabatan']."'>".$j['nama_jabatan']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small">Tanggal Masuk</label>
                                <input type="date" name="tgl_masuk" class="form-control bg-light border-0" required>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" name="simpan" class="btn btn-purple px-5 shadow-sm">Simpan Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>NIK</th>
                                    <th>Nama Karyawan</th>
                                    <th>Jabatan</th>
                                    <th>Tgl Masuk</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query_tampil = mysqli_query($conn, "SELECT karyawan.*, jabatan.nama_jabatan 
                                                                    FROM karyawan 
                                                                    LEFT JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan 
                                                                    ORDER BY karyawan.id_karyawan DESC");
                                
                                while ($r = mysqli_fetch_array($query_tampil)) {
                                ?>
                                <tr>
                                    <td class="ps-4"><?php echo $no++; ?></td>
                                    <td class="text-secondary"><?php echo $r['nik']; ?></td>
                                    <td class="fw-bold"><?php echo $r['nama_karyawan']; ?></td>
                                    <td><span class="badge bg-purple bg-opacity-10 text-purple"><?php echo $r['nama_jabatan'] ?? 'N/A'; ?></span></td>
                                    <td><?php echo date('d-m-Y', strtotime($r['tgl_masuk'])); ?></td>
                                    <td class="text-center pe-4">
                                        <a href="update_karyawan.php?id=<?php echo $r['id_karyawan']; ?>" class="btn btn-sm btn-warning text-white px-3">Update</a>
                                        <a href="?hapus=<?php echo $r['id_karyawan']; ?>" class="btn btn-sm btn-danger px-3" onclick="return confirm('Hapus data?')">Hapus</a>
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