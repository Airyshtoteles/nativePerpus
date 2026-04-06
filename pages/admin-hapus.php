<?php
include "koneksi/conn.php";

$id = $_GET['id'];
$stmt = $c->prepare("DELETE FROM tb_admin WHERE id_admin=?");
$stmt->execute([$id]);

echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Terhapus!',
        text: 'Data berhasil dihapus',
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        window.location='/nativePerpus/admin';
    });
</script>";
?>