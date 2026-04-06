<?php
include "koneksi/conn.php";

$query = $c->query("
    SELECT b.*, r.nama_rak, k.nama_kategori
    FROM tb_buku b
    LEFT JOIN tb_rak r ON b.id_rak = r.id_rak
    LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
");

$total = $query->rowCount();

$dataPeminjaman = $c->query("SELECT * FROM tb_transaksi");
$totalPeminjaman = $dataPeminjaman->rowCount();

$dataSiswa = $c->query("SELECT * FROM tb_siswa WHERE status = 'A'");
$totalSiswa = $dataSiswa->rowCount();
?>

<div class="content-wrapper">
    <h2 class="mb-4">Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Buku</h5>
                <h3><?= $total; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Siswa Aktif</h5>
                <h3><?= $totalSiswa; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Peminjaman</h5>
                <h3><?= $totalPeminjaman; ?></h3>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table id="tabelDataTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Buku</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Rak</th>
                    <th>Kategori</th>
                    <th>Cover</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($query as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['id_buku'] ?></td>
                    <td><?= $row['judul'] ?></td>
                    <td><?= $row['pengarang'] ?></td>
                    <td><?= $row['penerbit'] ?></td>
                    <td><?= $row['tahun_terbit'] ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td><?= $row['nama_rak'] ?></td>
                    <td><?= $row['nama_kategori'] ?></td>
                    <td>
                        <img src="/nativePerpus/gambar/cover/<?= $row['cover'] ?>" width="50">
                    </td>
                    <td><?= $row['jumlah_buku_tersedia'] > 0 ? 'Tersedia' : 'Kosong'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>