<?php
include "koneksi/conn.php";

$data = $c->query("SELECT * FROM tb_kategori");
$total = $data->rowCount();
?>

<div class="content-wrapper">
    <h2 class="mb-4">Data Kategori Buku</h2>
    <a href="/nativePerpus/kategori-tambah" class="btn btn-primary mb-3">
        <i class="bi bi-journal-plus"></i> Tambah Kategori
    </a>
    
    <div class="card p-3 mb-3">
        <h5>Jumlah Kategori Buku</h5>
        <h3><?= $total ?></h3>
    </div>
    
    <table id="tabelDataTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_kategori'] ?></td>
                <td>
                    <a href="/nativePerpus/kategori-edit?id=<?= $row['id_kategori'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="#" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $row['id_kategori'] ?>" data-url="kategori-hapus">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>