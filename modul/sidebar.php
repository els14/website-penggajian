<div class="sidebar d-flex flex-column p-3 text-white bg-purple" style="width: 280px; min-height: 100vh; background-color: #591858;">
    <h3 class="text-center fw-bold mb-4">PENGGAJIAN</h3>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white">Dashboard</a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link text-white fw-bold" style="cursor: default;">Master Data</a>
            <ul class="nav flex-column ms-3">
                <li>
                    <a href="jabatan.php" class="nav-link text-white-50 small">- Data Jabatan</a>
                </li>
                <li>
                    <a href="karyawan.php" class="nav-link text-white-50 small">- Data Karyawan</a>
                </li>
            </ul>
        </li>

        <li><a href="pinjaman.php" class="nav-link text-white">Transaksi Pinjaman</a></li>
        <li><a href="penggajian.php" class="nav-link text-white">Transaksi Penggajian</a></li>
        <li><a href="laporan.php" class="nav-link text-white">Laporan</a></li>
    </ul>
    <hr>
    <div class="logout-section">
        <a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="nav-link text-warning fw-bold">Logout</a>
    </div>
</div>