<?php
include "config/koneksi.php";

// Ambil ID dari URL
$id = $_GET['id'];

// Query untuk mengambil data jabatan berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM jabatan WHERE id_jabatan='$id'");
$data  = mysqli_fetch_array($query);

// Logika Update Data
if (isset($_POST['update'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_jabatan']);
    $gapok     = $_POST['gapok'];
    $tunjangan = $_POST['tunjangan'];

    // Validasi angka tidak boleh minus [cite: 53]
    if ($gapok < 0 || $tunjangan < 0) {
        echo "<script>alert('Gaji tidak boleh minus!');</script>";
    } else {
        // Update menggunakan nama kolom tunjangan_makan sesuai database Anda
        $update = mysqli_query($conn, "UPDATE jabatan SET 
                    nama_jabatan = '$nama', 
                    gapok = '$gapok', 
                    tunjangan_makan = '$tunjangan' 
                    WHERE id_jabatan = '$id'");

        if ($update) {
            header("location:jabatan.php");
            exit();
        } else {
            echo "Gagal update: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Data Jabatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .bg-toska { background: #591858; color: white; }
        .btn-toska { background: #591858; color: white; border: none; }
        .btn-toska:hover { background: #591858; color: white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-toska">
                    <h5 class="mb-0">Edit Data</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Jabatan</label>
                            <input type="text" name="nama_jabatan" class="form-control" 
                                   value="<?php echo $data['nama_jabatan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gaji Pokok</label>
                            <input type="number" name="gapok" class="form-control" 
                                   value="<?php echo $data['gapok']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tunjangan Makan</label>
                            <input type="number" name="tunjangan" class="form-control" 
                                   value="<?php echo $data['tunjangan_makan']; ?>" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="jabatan.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" name="update" class="btn btn-toska">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>