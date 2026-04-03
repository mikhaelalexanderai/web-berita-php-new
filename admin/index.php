<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include 'connectionA.php';
$page = $_GET['page'] ?? '';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - <?= $_GET['page'] ?? '' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            background-color: #ffffff;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #1f2937;
            padding: 20px;
            color: #ffffff;
            transition: left 0.3s;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #FFD700;
            color: #000000;
        }

        .topbar {
            background-color: #3b82f6;
            padding: 12px 20px;
            color: #ffffff;
            border-radius: 0.5rem;
            margin-bottom: 20px;
        }

        .card-stat {
            border-radius: 1rem;
            color: #ffffff;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-5px);
        }

        .card-1 {
            background: #FF4500;
        }

        .card-2 {
            background: #800080;
        }

        .card-3 {
            background: #6495ED;
        }

        .btn-primary {
            background-color: #FFA500;
            border: none;
        }

        .btn-primary:hover {
            background-color: #FF8C00;
        }

        /* Tampilan Mobile sidebar */
        @media (max-width:767.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -260px;
                width: 250px;
                height: 100%;
                z-index: 1040;
                overflow-y: auto;
            }

            .sidebar.show {
                left: 0;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 1030;
            }

            .overlay.show {
                display: block;
            }

            .mobile-topbar {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 1050;
                display: flex;
                justify-content: space-between;
                align-items: center;
                background-color: #3b82f6;
                padding: 12px 20px;
                color: white;
            }

            main {
                padding-top: 70px;
            }
        }
    </style>
</head>

<body>
    <div class="d-md-none mobile-topbar">
        <button class="btn btn-light" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <span class="fw-bold">Dashboard Admin</span>
    </div>
    <div class="overlay" id="overlay"></div>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 sidebar" id="sidebar">
                <br><br>
                <a href="index.php?page=home" class="<?= $page == 'home' || $page == '' ? 'active' : '' ?>"><i
                        class="fa fa-home me-2"></i> Home</a>
                <a href="index.php?page=user" class="<?= $page == 'user' ? 'active' : '' ?>"><i
                        class="fa fa-users me-2"></i> User</a>
                <a href="index.php?page=kategori" class="<?= $page == 'kategori' ? 'active' : '' ?>"><i
                        class="fa fa-list-alt me-2"></i> Kategori</a>
                <a href="index.php?page=berita" class="<?= $page == 'berita' ? 'active' : '' ?>"><i
                        class="fa fa-newspaper me-2"></i> Berita</a>
                <a href="logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
            </nav>
            <main class="col-md-10 ms-sm-auto px-md-4 mt-3">
                <div class="topbar d-none d-md-flex justify-content-between align-items-center">
                    <h2>Dashboard Admin</h2>
                </div>
                <div class="row mb-4">
                    <div class="col-md-2 col-6 mb-3">
                        <div class="card-stat card-1 text-center">
                            <h5>User</h5>
                            <p><?= $koneksi->query('SELECT * FROM user')->num_rows ?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="card-stat card-2 text-center">
                            <h5>Kategori</h5>
                            <p><?= $koneksi->query('SELECT * FROM kategori')->num_rows ?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="card-stat card-3 text-center">
                            <h5>Berita</h5>
                            <p><?= $koneksi->query('SELECT * FROM berita')->num_rows ?></p>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <?php
                    switch ($page) {
                        case 'user':
                            include 'user.php';
                            break;
                        case 'kategori':
                            include 'kategori.php';
                            break;
                        case 'berita':
                            include 'berita.php';
                            break;
                        default:
                            echo '<div class="card p-4 shadow"><h3>Selamat datang di Dashboard Admin</h3><p>Pilih menu di sidebar untuk mengelola data.</p></div>';
                    }
                    ?>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const toggleBtn = document.getElementById('sidebarToggle');
        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
</body>

</html>
