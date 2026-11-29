<?php
session_start();
include "config/koneksi.php"; // Pastikan jalur file koneksi benar [cite: 34, 35]

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Mencocokkan data ke tabel users sesuai Modul 2 [cite: 68]
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $data['username'];
        $_SESSION['status'] = "login";

        // Langsung pindah ke dashboard [cite: 40]
        header("location:index.php");
        exit();
    } else {
        echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #8661e4, #FFFFFF); 
            height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .card { border: none; border-radius: 15px; }
        .btn-toska { background: #8661e4; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg p-4">
                    <h3 class="text-center fw-bold mb-4" style="color: #8661e4;">LOGIN</h3>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-toska w-100 py-2">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>