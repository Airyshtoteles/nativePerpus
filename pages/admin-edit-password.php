<?php
include "koneksi/conn.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<div class='alert alert-danger'>ID tidak ditemukan</div>";
    exit;
}

// ambil data
$stmt = $c->prepare("SELECT * FROM tb_admin WHERE id_admin=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

// ======================== UPDATE PASSWORD ========================
if (isset($_POST['update_password'])) {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // validasi
    if($password != $confirm) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Konfirmasi password tidak cocok'
            });
        </script>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $c->prepare("UPDATE tb_admin SET password=? WHERE id_admin=?");
        $stmt->execute([$hash, $id]);

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Password berhasil diupdate',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location='/nativePerpus/admin';
            });
        </script>";
    }
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Edit Password Pustakawan</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama Pustakawan</label>
            <input type="text" name="nama" class="form-control" readonly value="<?= $data['nama']; ?>">
        </div>
        <div class="mb-2">
            <label>Password Baru</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        
        <!-- tombol -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <!-- KIRI -->
            <div class="d-flex gap-2">
                <button name="update_password" class="btn btn-success">
                    <i class="bi bi-save"></i> Update Password
                </button>
                <button type="reset" class="btn btn-warning">
                    <i class="bi bi-arrow-counterclockwise"></i> Batal
                </button>
            </div>
            <!-- KANAN -->
            <a href="/nativePerpus/admin" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle-fill"></i> Kembali
            </a>
        </div>
    </form>
</div>