<?php
include "koneksi/conn.php";

$query = $c->query("
    SELECT b.*, r.nama_rak, k.nama_kategori
    FROM tb_buku b
    LEFT JOIN tb_rak r ON b.id_rak = r.id_rak
    LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
");

$total = $query->rowCount();
?>

<div class="content-wrapper">
    <h2 class="mb-4">Data Buku</h2>
    
    <a href="/nativePerpus/buku-tambah" class="btn btn-primary mb-3">
        <i class="bi bi-book"></i>+ Tambah Buku
    </a>
    
    <a href="/nativePerpus/buku-report" class="btn btn-warning mb-3">
        <i class="bi bi-files"></i> Laporan
    </a>

    <div class="card p-3 mb-3">
        <h5>Total Buku</h5>
        <h3><?= $total ?></h3>
    </div>

    <div class="table-responsive">
        <form method="POST" action="/nativePerpus/pages/buku-print-multi.php" target="_blank">
            <button type="submit" class="btn btn-success mb-3">
                <i class="bi bi-printer"></i> Print QR Terpilih
            </button>
            <a href="/nativePerpus/buku-scan" class="btn btn-info mb-3">
                <i class="bi bi-qr-code-scan"></i> Cari Buku dari QR-Code
            </a>
            
            <table id="tabelDataTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>No</th>
                        <th>ID Buku</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Tersedia</th>
                        <th>Rak</th>
                        <th>Kategori</th>
                        <th>QrCode</th>
                        <th>Cover</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($query as $row): ?>
                    <tr>
                        <td>
                            <input type="checkbox" name="pilih[]" value="<?= $row['qr'] ?>">
                        </td>
                        <td><?= $no++ ?></td>
                        <td><?= $row['id_buku'] ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['pengarang'] ?></td>
                        <td><?= $row['penerbit'] ?></td>
                        <td><?= $row['tahun_terbit'] ?></td>
                        <td><?= $row['stok'] ?></td>
                        <td><?= $row['jumlah_buku_tersedia'] ?></td>
                        <td><?= $row['nama_rak'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td>
                            <img src="/nativePerpus/gambar/qrcode/<?= $row['qr'] ?>" width="60" style="cursor:pointer" class="img-qr" data-src="/nativePerpus/gambar/qrcode/<?= $row['qr'] ?>" data-judul="<?= $row['judul'] ?>" data-pengarang="<?= $row['pengarang'] ?>" data-penerbit="<?= $row['penerbit'] ?>" data-tahun="<?= $row['tahun_terbit'] ?>">
                            <a href="/nativePerpus/gambar/qrcode/<?= $row['qr'] ?>" class="btn btn-success btn-sm mt-2" download>
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                        <td>
                            <img src="/nativePerpus/gambar/cover/<?= $row['cover'] ?>" width="50">
                        </td>
                        <td>
                            <a href="/nativePerpus/buku-print?id=<?= $row['id_buku'] ?>" class="btn btn-info btn-sm" target="_blank">
                                <i class="bi bi-printer"></i>
                            </a>
                            <a href="/nativePerpus/buku-edit?id=<?= $row['id_buku'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="#" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $row['id_buku'] ?>" data-url="buku-hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </form>
    </div>

    <!-- Modal QR -->
    <div class="modal fade" id="modalQR" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <h5 class="text-center mb-3">QR Code Buku</h5>
                <div class="text-center">
                    <img id="qrPreview" src="" style="width:200px;">
                    <br>
                    <a id="downloadQR" class="btn btn-success mt-2" download>
                        <i class="bi bi-download"></i> Download QR
                    </a>
                </div>
                <div class="mt-3">
                    <p><b>Judul:</b> <span id="modalJudul"></span></p>
                    <p><b>Pengarang:</b> <span id="modalPengarang"></span></p>
                    <p><b>Penerbit:</b> <span id="modalPenerbit"></span></p>
                    <p><b>Tahun Terbit:</b> <span id="modalTahun"></span></p>
                </div>
                <button class="btn btn-secondary mt-2" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.img-qr').forEach(img => {
        img.addEventListener('click', function() {
            let src = this.dataset.src;
            document.getElementById('qrPreview').src = src;
            document.getElementById('downloadQR').href = src;
            
            document.getElementById('modalJudul').innerText = this.dataset.judul;
            document.getElementById('modalPengarang').innerText = this.dataset.pengarang;
            document.getElementById('modalPenerbit').innerText = this.dataset.penerbit;
            document.getElementById('modalTahun').innerText = this.dataset.tahun;
            
            let modal = new bootstrap.Modal(document.getElementById('modalQR'));
            modal.show();
        });
    });

    document.getElementById("checkAll").addEventListener("click", function() {
        let checkboxes = document.querySelectorAll('input[name="pilih[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    document.querySelector("form").addEventListener("submit", function(e) {
        let checked = document.querySelectorAll('input[name="pilih[]"]:checked');
        if(checked.length === 0) {
            e.preventDefault();
            Swal.fire('Pilih data dulu!');
        }
    });
</script>