<?php
session_start();
include "koneksi/conn.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ambil user
    $stmt = $c->prepare("SELECT * FROM tb_admin WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user){
        // cek password hash
        if(password_verify($password, $user['password'])) {
            // simpan session
            $_SESSION['login'] = true;
            $_SESSION['id_admin'] = $user['id_admin'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['success'] = "Login berhasil!";
            header("Location: /nativePerpus/");
            exit;
        } else {
            $_SESSION['error'] = "Password salah";
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan";
    }
    header("Location: /nativePerpus/login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Perpustakaan SD</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <!-- CSS -->
    <link href="css/loginStyle.css" rel="stylesheet" />
    <!-- sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php if(isset($_SESSION['success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $_SESSION['success'] ?>',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= $_SESSION['error'] ?>'
        });
    </script>
    <?php unset($_SESSION['error']); endif; ?>

    <div class="login-container">
        <div class="login-card">
            <!-- LOGO -->
            <div class="text-center mb-3">
                <img src="gambar/LogoTutWuriHandayani_.png" class="login-logo" />
                <h5 class="mt-2 text-white">PERPUSTAKAAN SDN 1</h5>
                <small class="text-light">Silakan login untuk melanjutkan</small>
            </div>
            <!-- FORM -->
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-white">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" />
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" />
                        <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 mt-3">
                    Login
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("eyeIcon");
            if (password.type === "password") {
                password.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                password.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>
</body>
</html>