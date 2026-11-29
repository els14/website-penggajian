<?php
// Memulai session
session_start();

// Menghapus semua variabel session
session_unset();

// Menghancurkan session yang ada
session_destroy();

// Mengarahkan pengguna kembali ke halaman login
header("location:login.php");
exit();
?>