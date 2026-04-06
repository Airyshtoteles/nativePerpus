<?php
include "koneksi/conn.php";

if(isset($_POST['simpan'])){
    $nama_kategori = $_POST['nama_kategori'];

    $stmt = $c->prepare("INSERT INTO tb_kategori (nama_kategori) VALUES (?)");
    $stmt->execute([$nama_kategori]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location='/nativePerpus/kategori';
        });
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Tambah Data Kategori Buku</h2>
    <form method="POST">
        <div class="mb-2">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
        </div>
        
        <!-- tombol -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <!-- KIRI -->
            <div class="d-flex gap-2">
                <button name="simpan" class="btn btn-success">
                    <i class="bi bi-floppy"></i> Simpan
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