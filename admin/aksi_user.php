<?php
include 'connectionA.php';
session_start(); // Session aktif untuk cek logout otomatis

$proses = $_GET['proses'] ?? '';

switch ($proses) {
    // Added User
    case 'input':
        $username = $_POST['username'];
        $pass = $_POST['pass'];

        if (empty($pass)) {
            die('Password harus diisi.');
        }

        $password_hashed = md5($pass);

        $stmt = $koneksi->prepare('INSERT INTO user (username, password, level) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $password_hashed, $_POST['level']);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php?page=user');
        break;

    //  Update User
    case 'update':
        $id = (int) $_POST['id'];
        $username = $_POST['username'];
        $level = $_POST['level'];
        $pass = $_POST['pass'];

        if (!empty($pass)) {
            $password_hashed = md5($pass);
            $stmt = $koneksi->prepare('UPDATE user SET username=?, password=?, level=? WHERE id=?');
            $stmt->bind_param('sssi', $username, $password_hashed, $level, $id);
        } else {
            $stmt = $koneksi->prepare('UPDATE user SET username=?, level=? WHERE id=?');
            $stmt->bind_param('ssi', $username, $level, $id);
        }
        $stmt->execute();
        $stmt->close();

        header('Location: index.php?page=user');
        break;

    //  Hapus User
    case 'hapus':
        $id = (int) $_GET['id'];

        // Jika hapus akun sendiri yang sedang aktif akan logout otomatis
        if (isset($_SESSION['iduser']) && $_SESSION['iduser'] == $id) {
            $stmt = $koneksi->prepare('DELETE FROM user WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            // Hapus session
            session_unset();
            session_destroy();

            header('Location: login.php');
            exit();
        } else {
            // Hapus akun lain
            $stmt = $koneksi->prepare('DELETE FROM user WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            header('Location: index.php?page=user');
            exit();
        }
        break;

    default:
        header('Location: index.php?page=user');
        break;
}
?>
