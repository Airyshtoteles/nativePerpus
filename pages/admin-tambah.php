<?php
include "koneksi/conn.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 2;

    $stmt = $c->prepare("INSERT INTO tb_admin (nama, username, password, role) VALUES (?,?,?,?)");
    $stmt->execute([$nama, $username, $password, $role]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/admin';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Tambah Data Pustakawan</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="d-flex gap-2">
                <button name="simpan" class="btn btn-success">
                    <i class="bi bi-floppy"></i> Simpan
                </button>
                <button type="reset" class="btn btn-warning">
                    <i class="bi bi-arrow-counterclockwise"></i> Batal
                </button>
            </div>
            
            <a href="/nativePerpus/admin" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle-fill"></i> Kembali
            </a>
        </div>
    </form>
</div>