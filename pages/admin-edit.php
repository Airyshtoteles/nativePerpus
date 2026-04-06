<?php
include "koneksi/conn.php";

$id = $_GET['id'];

$stmt = $c->prepare("SELECT * FROM tb_admin WHERE id_admin=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];

    $stmt = $c->prepare("UPDATE tb_admin SET nama=?, username=? WHERE id_admin=?");
    $stmt->execute([$nama, $username, $id]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil diupdate',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/admin';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Edit Data Pustakawan</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control">
        </div>
        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" value="<?= $data['username'] ?>" class="form-control">
        </div>
        
        <!-- tombol -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <!-- KIRI -->
            <div class="d-flex gap-2">
                <button name="update" class="btn btn-success">
                    <i class="bi bi-save"></i> Update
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