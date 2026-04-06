<?php
include "koneksi/conn.php";

$data = $c->query("SELECT * FROM tb_rak");
$total = $data->rowCount();
?>

<div class="content-wrapper">
    <h2 class="mb-4">Data Rak Buku</h2>
    <a href="/nativePerpus/rak-tambah" class="btn btn-primary mb-3">
        <i class="bi bi-folder-plus"></i> Tambah Rak
    </a>
    
    <div class="card p-3 mb-3">
        <h5>Jumlah Rak Buku</h5>
        <h3><?= $total ?></h3>
    </div>
    
    <table id="tabelDataTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_rak'] ?></td>
                <td><?= $row['lokasi'] ?></td>
                <td>
                    <a href="/nativePerpus/rak-edit?id=<?= $row['id_rak'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="#" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $row['id_rak'] ?>" data-url="rak-hapus">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>