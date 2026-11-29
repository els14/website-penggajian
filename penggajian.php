<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// 1. Logika Simpan & Update Gaji
if (isset($_POST['simpan_gaji'])) {
    $id_penggajian = $_POST['id_penggajian'];
    $id_karyawan = $_POST['id_karyawan'];
    $bulan_tahun = mysqli_real_escape_string($conn, $_POST['bulan_tahun']);

    // Ambil data gaji pokok dan tunjangan makan
    $query_k = "SELECT karyawan.*, jabatan.gapok, jabatan.tunjangan_makan 
                FROM karyawan 
                JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan 
                WHERE karyawan.id_karyawan = '$id_karyawan'";
    $sql_k = mysqli_query($conn, $query_k);
    $k = mysqli_fetch_array($sql_k);

    if ($k) {
        // PERBAIKAN: Ambil potongan dengan status 'Aktif'
        $query_p = "SELECT cicilan_per_bulan FROM pinjaman 
                    WHERE id_karyawan = '$id_karyawan' AND status = 'Aktif' LIMIT 1";
        $sql_p = mysqli_query($conn, $query_p);
        $p = mysqli_fetch_array($sql_p);
        
        // Nominal potongan dari kolom cicilan_per_bulan
        $potongan = isset($p['cicilan_per_bulan']) ? $p['cicilan_per_bulan'] : 0;

        // Hitung Gaji Bersih
        $gaji_bersih = ($k['gapok'] + $k['tunjangan_makan']) - $potongan;

        if (!empty($id_penggajian)) {
            $query = "UPDATE penggajian SET id_karyawan='$id_karyawan', bulan_tahun='$bulan_tahun', 
                      potongan_pinjaman='$potongan', gaji_bersih='$gaji_bersih' 
                      WHERE id_penggajian='$id_penggajian'";
        } else {
            $query = "INSERT INTO penggajian (id_karyawan, bulan_tahun, potongan_pinjaman, gaji_bersih) 
                      VALUES ('$id_karyawan', '$bulan_tahun', '$potongan', '$gaji_bersih')";
        }
        
        mysqli_query($conn, $query);
        header("location:penggajian.php?pesan=berhasil");
        exit();
    }
}

// 2. Logika Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM penggajian WHERE id_penggajian='$id'");
    header("location:penggajian.php?pesan=hapus");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="d-flex">
    
    <?php include "modul/sidebar.php"; ?>

    <div class="main-content w-100 bg-light">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Riwayat Penggajian Karyawan</h4>
                <button class="btn btn-success px-4" onclick="tambahGaji()">
                    <i class="bi bi-plus-circle me-2"></i> Hitung Gaji Baru
                </button>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Bulan/Tahun</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Potongan Pinjaman</th>
                                <th>Gaji Bersih</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = "SELECT p.*, k.nama_karyawan, j.nama_jabatan 
                                    FROM penggajian p
                                    JOIN karyawan k ON p.id_karyawan = k.id_karyawan
                                    JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                                    ORDER BY p.id_penggajian DESC";
                            $tampil = mysqli_query($conn, $sql);
                            while($d = mysqli_fetch_array($tampil)) {
                            ?>
                            <tr>
                                <td class="ps-4"><?php echo $no++; ?></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info"><?php echo $d['bulan_tahun']; ?></span></td>
                                <td class="fw-bold"><?php echo $d['nama_karyawan']; ?></td>
                                <td><?php echo $d['nama_jabatan']; ?></td>
                                <td class="text-danger">- Rp <?php echo number_format($d['potongan_pinjaman'], 0, ',', '.'); ?></td>
                                <td class="text-success fw-bold">Rp <?php echo number_format($d['gaji_bersih'], 0, ',', '.'); ?></td>
                                <td class="text-center pe-4">
                                    <button class="btn btn-warning btn-sm text-white" 
                                            onclick="editGaji('<?php echo $d['id_penggajian']; ?>', '<?php echo $d['id_karyawan']; ?>', '<?php echo $d['bulan_tahun']; ?>')">
                                        Update
                                    </button>
                                    <a href="?hapus=<?php echo $d['id_penggajian']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data gaji?')">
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

    <div class="modal fade" id="modalGaji" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Proses Gaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="id_penggajian" id="id_penggajian_modal">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Karyawan</label>
                            <select name="id_karyawan" id="id_karyawan_modal" class="form-select" required>
                                <option value="">-- Pilih Karyawan --</option>
                                <?php
                                $sql_kar = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama_karyawan ASC");
                                while($rk = mysqli_fetch_array($sql_kar)) {
                                    echo "<option value='$rk[id_karyawan]'>$rk[nama_karyawan]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Bulan & Tahun</label>
                            <input type="text" name="bulan_tahun" id="bulan_tahun_modal" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="simpan_gaji" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('modalGaji'));

        function tambahGaji() {
            document.getElementById('modalTitle').innerText = "Hitung Gaji Baru";
            document.getElementById('id_penggajian_modal').value = "";
            document.getElementById('id_karyawan_modal').value = "";
            document.getElementById('bulan_tahun_modal').value = "";
            myModal.show();
        }

        function editGaji(id, id_kar, bulan) {
            document.getElementById('modalTitle').innerText = "Update Data Gaji";
            document.getElementById('id_penggajian_modal').value = id;
            document.getElementById('id_karyawan_modal').value = id_kar;
            document.getElementById('bulan_tahun_modal').value = bulan;
            myModal.show();
        }
    </script>
</body>
</html>