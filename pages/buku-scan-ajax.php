<?php
// pages/buku-scan-ajax.php
include "../koneksi/conn.php";

if(isset($_POST['isbn'])) {
    $isbn = $_POST['isbn'];
    
    $stmt = $c->prepare("
        SELECT b.*, r.nama_rak, k.nama_kategori 
        FROM tb_buku b
        LEFT JOIN tb_rak r ON b.id_rak = r.id_rak
        LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
        WHERE b.isbn = ?
    ");
    $stmt->execute([$isbn]);
    $buku = $stmt->fetch(PDO::FETCH_ASSOC);

    if($buku) {
        $coverHtml = (!empty($buku['cover'])) 
            ? '<img src="/nativePerpus/gambar/cover/' . htmlspecialchars($buku['cover']) . '" width="120" class="img-thumbnail" alt="Cover Buku">' 
            : '<span class="text-muted">Tidak ada cover</span>';

        echo '<div class="alert alert-success">Buku Ditemukan!</div>';
        echo '<div class="text-center mb-3">' . $coverHtml . '</div>';
        echo '<table class="table table-bordered">';
        echo '<tr><th>ID Buku</th><td>' . htmlspecialchars($buku['id_buku']) . '</td></tr>';
        echo '<tr><th>ISBN</th><td>' . htmlspecialchars($buku['isbn']) . '</td></tr>';
        echo '<tr><th>Judul</th><td>' . htmlspecialchars($buku['judul']) . '</td></tr>';
        echo '<tr><th>Pengarang</th><td>' . htmlspecialchars($buku['pengarang']) . '</td></tr>';
        echo '<tr><th>Penerbit</th><td>' . htmlspecialchars($buku['penerbit']) . '</td></tr>';
        echo '<tr><th>Tahun</th><td>' . htmlspecialchars($buku['tahun_terbit']) . '</td></tr>';
        echo '<tr><th>Stok</th><td>' . htmlspecialchars($buku['stok']) . '</td></tr>';
        echo '<tr><th>Tersedia</th><td>' . htmlspecialchars($buku['jumlah_buku_tersedia']) . '</td></tr>';
        echo '<tr><th>Rak</th><td>' . htmlspecialchars($buku['nama_rak']) . '</td></tr>';
        echo '<tr><th>Kategori</th><td>' . htmlspecialchars($buku['nama_kategori']) . '</td></tr>';
        echo '</table>';
        
        echo '<a href="/nativePerpus/buku-edit?id=' . $buku['id_buku'] . '" class="btn btn-warning mt-2"><i class="bi bi-pencil-square"></i> Edit Buku</a> ';
        echo '<a href="/nativePerpus/buku-hapus?id=' . $buku['id_buku'] . '" class="btn btn-danger mt-2" onclick="return confirm(\'Yakin hapus?\')"><i class="bi bi-trash"></i> Hapus</a> ';
    } else {
        echo '<div class="alert alert-danger">Buku dengan ISBN/Kode <b>' . htmlspecialchars($isbn) . '</b> tidak ditemukan di sistem.</div>';
    }
}
?>