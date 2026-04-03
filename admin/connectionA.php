<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'web-berita-php-new');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>
