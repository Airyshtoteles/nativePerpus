<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: /nativePerpus/login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Perpustakaan SD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="css/myStyle.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>

<body>
    <header class="navbar header-custom sticky-top shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-light me-3" id="toggleSidebar">=</button>
                <img src="gambar/LogoTutWuriHandayani_.png" class="logo-header me-2" />
                <span class="navbar-brand text-white fw-bold mb-0"> PERPUSTAKAAN SDN 1 </span>
            </div>
            <div class="dropdown">
                <button class="btn admin-btn" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end admin-menu">
                    <div class="admin-header" style="padding-left: 10px">
                        <div class="admin-name">Admin</div>
                        <div class="admin-email">admin@perpus.id</div>
                    </div>
                    <hr />
                    <a class="dropdown-item" href="#"> <i class="bi bi-person me-2"></i> Profile </a>
                    <a class="dropdown-item text-danger" href="/nativePerpus/logout.php"> <i class="bi bi-box-arrow-right me-2"></i> Logout </a>
                </div>
            </div>
        </div>
    </header>

    <div class="app-container">
        <aside id="sidebarMenu" class="sidebar collapsed">
            <?php include "menu.php"; ?>
            <hr />
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="/nativePerpus/logout.php">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="menu-text">Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <?php
            $page = $_GET['page'] ?? 'dashboard';

            $allowed = [
                'index', 'dashboard',
                'rak', 'rak-tambah', 'rak-edit', 'rak-hapus',
                'kategori', 'kategori-tambah', 'kategori-edit', 'kategori-hapus',
                'buku', 'buku-tambah', 'buku-edit', 'buku-hapus', 'buku-print', 'buku-download', 'buku-scan', 'buku-report',
                'siswa',
                'pinjam',
                'kembali',
                'admin', 'admin-tambah', 'admin-edit', 'admin-edit-password', 'admin-hapus'
            ];

            if (in_array($page, $allowed)) {
                $file = "pages/$page.php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    echo "<h3>Halaman tidak ditemukan</h3>";
                }
            } else {
                echo "<h3>Halaman tidak ditemukan</h3>";
            }
            ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggleBtn = document.getElementById("toggleSidebar");
        const sidebar = document.getElementById("sidebarMenu");

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
        });

        document.querySelectorAll('.btn-hapus').forEach(button => {
            button.addEventListener('click', function() {
                let id = this.getAttribute('data-id');
                let url = this.getAttribute('data-url');

                Swal.fire({
                    title: 'Yakin hapus?',
                    text: "Data tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = '/nativePerpus/' + url + '?id=' + id;
                    }
                });
            });
        });

        $(document).ready(function () {
            $('#tabelDataTable').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });
        });
    </script>
</body>
</html>