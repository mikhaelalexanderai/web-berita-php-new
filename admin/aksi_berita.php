<?php
include 'connectionA.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$proses = $_GET['proses'] ?? '';

switch ($proses) {
    // Added Berita
    case 'input':
        $judul = $_POST['judul'];
        $isi = $_POST['berita'];
        $kategori = (int) $_POST['kategori'];
        $id_user = $_SESSION['iduser'] ?? 0; // ambil dari session login
        if ($id_user == 0) {
            die('Anda harus login untuk menambah berita.');
        }
        $tgl_posting = date('Y-m-d H:i:s');

        // Upload gambar
        $gambar = '';
        if (!empty($_FILES['file_image']['name'])) {
            $file_tmp = $_FILES['file_image']['tmp_name'];
            $file_name = time() . '_' . basename($_FILES['file_image']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed)) {
                move_uploaded_file($file_tmp, 'foto_berita/' . $file_name);
                $gambar = $file_name;
            }
        }

        $stmt = $koneksi->prepare('INSERT INTO berita (id_kategori, id_user, judul, isi_berita, tgl_posting, gambar) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('iissss', $kategori, $id_user, $judul, $isi, $tgl_posting, $gambar);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php?page=berita');
        exit();

    //  Update Berita
    case 'update':
        $id = (int) $_POST['id'];
        $judul = $_POST['judul'];
        $isi = $_POST['berita'];
        $kategori = (int) $_POST['kategori'];

        $gambar_sql = '';
        if (!empty($_FILES['file_image']['name'])) {
            $file_tmp = $_FILES['file_image']['tmp_name'];
            $file_name = time() . '_' . basename($_FILES['file_image']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed)) {
                // hapus gambar lama
                $res = $koneksi->query("SELECT gambar FROM berita WHERE id_berita='$id'");
                $row = $res->fetch_assoc();
                if (!empty($row['gambar']) && file_exists('foto_berita/' . $row['gambar'])) {
                    unlink('foto_berita/' . $row['gambar']);
                }
                move_uploaded_file($file_tmp, 'foto_berita/' . $file_name);
                $gambar_sql = ", gambar='$file_name'";
            }
        }

        $stmt = $koneksi->prepare("UPDATE berita SET id_kategori=?, judul=?, isi_berita=? $gambar_sql WHERE id_berita=?");
        $stmt->bind_param('issi', $kategori, $judul, $isi, $id);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php?page=berita');
        exit();

    //  Delete Berita
    case 'hapus':
        $id = (int) $_GET['id'];
        // hapus gambar lama
        $res = $koneksi->query("SELECT gambar FROM berita WHERE id_berita='$id'");
        $row = $res->fetch_assoc();
        if (!empty($row['gambar']) && file_exists('foto_berita/' . $row['gambar'])) {
            unlink('foto_berita/' . $row['gambar']);
        }

        $stmt = $koneksi->prepare('DELETE FROM berita WHERE id_berita=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php?page=berita');
        exit();

    default:
        header('Location: index.php?page=berita');
        exit();
}
