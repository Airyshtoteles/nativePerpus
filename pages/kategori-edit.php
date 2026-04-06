<?php
include "koneksi/conn.php";

$id = $_GET['id'];

$stmt = $c->prepare("SELECT * FROM tb_kategori WHERE id_kategori=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (isset($_POST['update'])) {
    $nama_kategori = $_POST['nama_kategori'];

    $stmt = $c->prepare("UPDATE tb_kategori SET nama_kategori=? WHERE id_kategori=?");
    $stmt->execute([$nama_kategori, $id]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil diupdate',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/kategori';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Edit Data Kategori Buku</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama_kategori" value="<?= $data['nama_kategori'] ?>" class="form-control">
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="d-flex gap-2">
                <button name="update" class="btn btn-success">
                    <i class="bi bi-save"></i> Update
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