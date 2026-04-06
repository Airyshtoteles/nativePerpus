<?php
include "koneksi/conn.php";

$id = $_GET['id'];

$stmt = $c->prepare("SELECT * FROM tb_rak WHERE id_rak=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if(isset($_POST['update'])){
    $nama_rak = $_POST['nama_rak'];
    $lokasi = $_POST['lokasi'];

    $stmt = $c->prepare("UPDATE tb_rak SET nama_rak=?, lokasi=? WHERE id_rak=?");
    $stmt->execute([$nama_rak, $lokasi, $id]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil diupdate',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/rak';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Edit Data Rak Buku</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama_rak" value="<?= $data['nama_rak'] ?>" class="form-control">
        </div>
        <div class="mb-2">
            <label>Lokasi</label>
            <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" class="form-control">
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