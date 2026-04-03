<?php
include 'connectionNA.php';

$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

if ($q) {

$query = mysqli_query($conn,
"SELECT b.*, u.username 
 FROM berita b 
 JOIN user u ON b.id_user=u.id 
 WHERE b.judul LIKE '%$q%'");

while($row=mysqli_fetch_assoc($query)):
?>

<a href="detail.php?id=<?= $row['id_berita'] ?>" class="search-item">
    <img src="admin/foto_berita/<?= $row['gambar'] ?>" class="search-img">

    <div class="ms-3">
        <div class="search-title"><?= $row['judul'] ?></div>
        <div class="search-meta">
            By <?= $row['username'] ?> • <?= date('d M Y', strtotime($row['tgl_posting'])) ?>
        </div>
    </div>
</a>

<?php endwhile; } ?>
