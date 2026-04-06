<?php
include "koneksi/conn.php";

if(isset($_POST['simpan'])){
    $nama_rak = $_POST['nama_rak'];
    $lokasi = $_POST['lokasi'];

    $stmt = $c->prepare("INSERT INTO tb_rak (nama_rak, lokasi) VALUES (?,?)");
    $stmt->execute([$nama_rak, $lokasi]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/rak';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Tambah Data Rak Buku</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama Rak</label>
            <input type="text" name="nama_rak" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" required>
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