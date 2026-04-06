<?php
include "koneksi/conn.php";

$data = $c->query("SELECT * FROM tb_admin WHERE role = '2'");
$total = $data->rowCount();
?>

<div class="content-wrapper">
    <h2 class="mb-4">Data Pustakawan</h2>
    <a href="/nativePerpus/admin-tambah" class="btn btn-primary mb-3">
        <i class="bi bi-person-plus"></i> Tambah Pustakawan
    </a>

    <div class="card p-3 mb-3">
        <h5>Jumlah Pustakawan</h5>
        <h3><?= $total ?></h3>
    </div>

    <table id="tabelDataTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['username'] ?></td>
                <td>********</td>
                <td>
                    <a href="/nativePerpus/admin-edit-password?id=<?= $row['id_admin'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-person-lock"></i>
                    </a>
                    <a href="/nativePerpus/admin-edit?id=<?= $row['id_admin'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="#" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $row['id_admin'] ?>" data-url="admin-hapus">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>