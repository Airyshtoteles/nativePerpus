<?php
include "koneksi/conn.php";
require_once "phpqrcode/qrlib.php";

$rak = $c->query("SELECT * FROM tb_rak");
$kategori = $c->query("SELECT * FROM tb_kategori");

if(isset($_POST['simpan'])) {
    $id_buku = $_POST['id_buku'];
    $isbn = $_POST['isbn'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $id_rak = $_POST['id_rak'];
    $id_kategori = $_POST['id_kategori'];

    $folder = "gambar/qrcode/";

    if(!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $file_name = "QR_".$isbn.".png";
    $file_path = $folder.$file_name;

    QRcode::png($isbn, $file_path, QR_ECLEVEL_L, 5);

    $cover_name = null;

    if (isset($_FILES['cover']) && $_FILES['cover']['error'] == 0) {
        $folder_cover = "gambar/cover/";

        if(!file_exists($folder_cover)){
            mkdir($folder_cover, 0777, true);
        }

        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $cover_name = "COVER_".$id_buku.".".$ext;

        move_uploaded_file($_FILES['cover']['tmp_name'], $folder_cover.$cover_name);
    }

    $stmt = $c->prepare("INSERT INTO tb_buku (id_buku, isbn, judul, pengarang, penerbit, tahun_terbit, stok, jumlah_buku_tersedia, id_rak, id_kategori, qr, cover) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    
    $stmt->execute([
        $id_buku,
        $isbn,
        $judul,
        $pengarang,
        $penerbit,
        $tahun,
        $stok,
        $stok,
        $id_rak,
        $id_kategori,
        $file_name,
        $cover_name
    ]);

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data buku ditambahkan',
            timer: 2000,
            showConfirmButton: false
        }).then(() => window.location='/nativePerpus/buku');
    </script>";
}
?>

<div class="content-wrapper">
    <h2 class="mb-4">Tambah Data Buku</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-2">
            <label>Id Buku</label>
            <input type="text" name="id_buku" class="form-control" placeholder="ID Buku" required>
        </div>
        <div class="mb-2">
            <label>No ISBN</label>
            <input type="text" name="isbn" class="form-control" placeholder="No ISBN" required>
        </div>
        <div class="mb-3">
            <label>QR Code ISBN</label>
            <div id="qrcode" style="margin-top:10px;"></div>
        </div>
        <div class="mb-2">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" placeholder="Judul" required>
        </div>
        <div class="mb-2">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control mb-2">
                <option value="">-- Pilih Kategori --</option>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-2">
            <label>Rak</label>
            <select name="id_rak" class="form-control mb-2">
                <option value="">-- Pilih Rak --</option>
                <?php foreach($rak as $r): ?>
                    <option value="<?= $r['id_rak'] ?>"><?= $r['nama_rak'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-2">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control" placeholder="Pengarang" required>
        </div>
        <div class="mb-2">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" placeholder="Penerbit" required>
        </div>
        <div class="mb-2">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control" placeholder="Tahun Terbit" required>
        </div>
        <div class="mb-2">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="Stok" required>
        </div>
        <div class="mb-2">
            <label>Cover Buku</label>
            <input type="file" name="cover" class="form-control" accept="image/*">
            <img id="preview" width="100" style="display:none; margin-top: 10px;">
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
            <a href="/nativePerpus/buku" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle-fill"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
    const isbnInput = document.querySelector('input[name="isbn"]');
    const qrContainer = document.getElementById("qrcode");
    let qr;

    isbnInput.addEventListener("keyup", function() {
        qrContainer.innerHTML = "";
        if(this.value !== "") {
            qr = new QRCode(qrContainer, {
                text: this.value,
                width: 150,
                height: 150
            });
        }
    });

    window.onload = function(){
        if(isbnInput.value !== "") {
            new QRCode(qrContainer, {
                text: isbnInput.value,
                width: 150,
                height: 150
            });
        }
    }

    document.querySelector('input[name="cover"]').onchange = e => {
        let reader = new FileReader();
        reader.onload = function(){
            let img = document.getElementById('preview');
            img.src = reader.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(e.target.files[0]);
    }
</script>