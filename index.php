<?php
include 'connectionNA.php';

$categories = mysqli_query($conn, 'SELECT * FROM kategori ORDER BY id ASC');
$latest = mysqli_query($conn, 'SELECT b.*, u.username FROM berita b JOIN user u ON b.id_user=u.id ORDER BY id_berita DESC LIMIT 5');

$categoryFilter = isset($_GET['category']) ? intval($_GET['category']) : 0;

if ($categoryFilter > 0) {
    $berita = mysqli_query(
        $conn,
        "SELECT b.*, u.username, k.nama_kategori 
         FROM berita b 
         JOIN user u ON b.id_user=u.id 
         JOIN kategori k ON b.id_kategori=k.id
         WHERE b.id_kategori=$categoryFilter
         ORDER BY b.id_berita DESC",
    );
} else {
    $berita = mysqli_query(
        $conn,
        "SELECT b.*, u.username, k.nama_kategori 
         FROM berita b 
         JOIN user u ON b.id_user=u.id 
         JOIN kategori k ON b.id_kategori=k.id
         ORDER BY b.id_berita DESC",
    );
}
?>

<!DOCTYPE html>

<html>

<head>
    <title>Portal Berita MB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            background: #f8fafc;
        }

        /* navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #ffffff;
        }

        .navbar-brand {
            font-weight: 700;
            color: #000000 !important;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            padding: 50px 30px;
            border-radius: 20px;
            text-align: center;
        }

        /* Card */
        .news-card {
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
            background: #ffffff;
        }


        .news-img {
            height: 350px;
        }

        .badge-cat {
            background: #ffffff;
            color: #4338ca;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
        }

        .btn-read {
            background: #4338ca;
            color: #ffffff;
            border-radius: 999px;
            font-size: 13px;
        }

        .btn-read:hover {
            background: #4338ca;
            color: #ffffff;
            border-radius: 999px;
            font-size: 13px;
        }

        /* Sidebar */
        .sidebar {
            background: #fff;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        /* Search */
        #searchResult {
            position: absolute;
            background: #fff;
            width: 100%;
            border-radius: 12px;
            max-height: 300px;
            overflow: auto;
            border: 1px solid #e2e8f0;
            z-index: 999;
        }

        .search-item {
            display: flex;
            padding: 10px;
            text-decoration: none;
            border-bottom: 1px solid #f1f5f9;
            color: inherit;
        }

        .search-item:hover {
            background: #f8fafc;
        }

        .search-img {
            width: 70px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .search-title {
            font-weight: 600;
            font-size: 14px;
        }

        .search-meta {
            font-size: 12px;
            color: #64748b;
        }
    </style>

</head>

<body>

    <nav class="navbar p-3">
        <div class="container">
            <a class="navbar-brand" href="index.php">BERITA MB</a>


            <div class="ms-auto position-relative" style="max-width:400px;width:100%;">
                <input type="text" id="search" class="form-control" placeholder="Cari berita...">
                <div id="searchResult"></div>
            </div>
        </div>


    </nav>

    <div class="container py-4">

        <div class="hero mb-4">
            <h1>Portal Berita MB</h1>
            <p>Berita cepat dan terpercaya</p>
        </div>

        <div class="row">

            <div class="col-lg-8">
                <div class="row">

                    <?php while($b = mysqli_fetch_assoc($berita)): ?>

                    <div class="col-md-6 mb-4">
                        <div class="card news-card h-100 shadow-sm"
                            onclick="window.location='detail.php?id=<?= $b['id_berita'] ?>'" style="cursor:pointer">

                            <img src="admin/foto_berita/<?= $b['gambar'] ?>" class="w-100 news-img">

                            <div class="p-3">
                                <span class="badge badge-cat"><?= $b['nama_kategori'] ?></span>
                                <h5 class="mt-2"><?= $b['judul'] ?></h5>

                                <small>
                                    By <?= $b['username'] ?> |
                                    <?= date('d M Y', strtotime($b['tgl_posting'])) ?>
                                </small>

                                <p><?= substr(strip_tags($b['isi_berita']), 0, 100) ?>...</p>
                                <span class="btn btn-read btn-sm">Selengkapnya</span>
                            </div>

                        </div>
                    </div>
                    <?php endwhile; ?>

                </div>
            </div>

            <div class="col-lg-4">

                <div class="sidebar">
                    <h5>Kategori</h5>
                    <p><a href="index.php">Semua</a></p>
                    <?php while($c = mysqli_fetch_assoc($categories)): ?>
                    <p><a href="?category=<?= $c['id'] ?>"><?= $c['nama_kategori'] ?></a></p>
                    <?php endwhile; ?>
                </div>

                <div class="sidebar">
                    <h5>Berita Terbaru</h5>
                    <?php while($l = mysqli_fetch_assoc($latest)): ?>
                    <p><a href="detail.php?id=<?= $l['id_berita'] ?>"><?= $l['judul'] ?></a></p>
                    <?php endwhile; ?>
                </div>

            </div>

        </div>
    </div>

    <script>
        const searchInput = document.getElementById("search");
        const searchResult = document.getElementById("searchResult");

        searchInput.addEventListener("keyup", function() {
            let query = this.value;
            if (query.length > 1) {
                fetch("search.php?q=" + encodeURIComponent(query))
                    .then(res => res.text())
                    .then(data => searchResult.innerHTML = data);
            } else {
                searchResult.innerHTML = "";
            }
        });

        document.addEventListener("click", function(e) {
            if (!searchInput.contains(e.target)) {
                searchResult.innerHTML = "";
            }
        });
    </script>

</body>

</html>
