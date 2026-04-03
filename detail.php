<?php
include 'connectionNA.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil detail berita
$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT b.*, u.username, k.nama_kategori 
 FROM berita b 
 JOIN user u ON b.id_user=u.id 
 JOIN kategori k ON b.id_kategori=k.id
 WHERE b.id_berita=$id",
    ),
);

if (!$data) {
    echo "<div class='container py-5'><h3>Berita tidak ditemukan</h3></div>";
    exit();
}

// Ambil berita lain (jangan ambil berita yang sedang ditampilkan)
$berita = mysqli_query(
    $conn,
    "SELECT b.*, u.username, k.nama_kategori 
 FROM berita b 
 JOIN user u ON b.id_user=u.id 
 JOIN kategori k ON b.id_kategori=k.id
 WHERE b.id_berita != $id
 ORDER BY b.id_berita DESC LIMIT 6",
);
?>

<!DOCTYPE html>

<html>

<head>
    <title>Portal Berita MB - <?= htmlspecialchars($data['judul']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #0f172a !important;
        }

        /* Detail */
        .detail-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #e2e8f0;
        }

        .detail-img {
            width: 100%;
            max-height: 600px;
            border-radius: 15px;
        }

        .badge-cat {
            background: #eef2ff;
            color: #4338ca;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
        }

        .detail-content {
            line-height: 1.8;
            color: #334155;
        }

        /* Card */
        .news-card {
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
            background: #fff;
        }

        .news-img {
            height: 350px;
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

        @media(max-width:768px) {
            .detail-img {
                max-height: 250px;
            }
        }
    </style>

</head>

<body>

    <!-- Navbar -->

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

        <div class="row">


            <div class="col-lg-8">

                <!-- Detail Berita -->
                <div class="detail-card mb-4">

                    <span class="badge badge-cat"><?= $data['nama_kategori'] ?></span>

                    <h2 class="mt-2 fw-bold"><?= htmlspecialchars($data['judul']) ?></h2>

                    <small class="text-muted">
                        By <?= htmlspecialchars($data['username']) ?> •
                        <?= date('d M Y', strtotime($data['tgl_posting'])) ?>
                    </small>

                    <?php if($data['gambar']): ?>
                    <img src="admin/foto_berita/<?= $data['gambar'] ?>" class="detail-img my-3">
                    <?php endif; ?>

                    <div class="detail-content">
                        <?= nl2br($data['isi_berita']) ?>
                    </div>

                    <a href="index.php" class="btn btn-read mt-3">Kembali</a>
                </div>

                <!-- List Berita -->
                <div class="row">
                    <?php while($b = mysqli_fetch_assoc($berita)): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card news-card shadow-sm h-100"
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
