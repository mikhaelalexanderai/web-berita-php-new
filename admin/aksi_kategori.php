<?php
include 'connectionA.php';

$proses = $_GET['proses'] ?? '';

switch ($proses) {
    // Added Kategori
    case 'input':
        $nama = $_POST['nama_kategori'];
        $ket = $_POST['keterangan'];

        $koneksi->query("INSERT INTO kategori (nama_kategori,keterangan)
                     VALUES ('$nama','$ket')") or die($koneksi->error);
        header('location:index.php?page=kategori');
        break;

    // Update Kategori
    case 'update':
        $id = $_POST['id'];
        $nama = $_POST['nama_kategori'];
        $ket = $_POST['keterangan'];

        $koneksi->query("UPDATE kategori SET
        nama_kategori='$nama',
        keterangan='$ket'
        WHERE id='$id'") or die($koneksi->error);

        header('location:index.php?page=kategori');
        break;

    // Delete Kategori
    case 'hapus':
        $id = $_GET['id'];
        $koneksi->query("DELETE FROM kategori WHERE id='$id'");
        header('location:index.php?page=kategori');
        break;
}
