<?php
session_start();
if (isset($_SESSION['user'])) {
    header('location:index.php');
    exit();
}

include 'connectionA.php';

if (isset($_POST['btnSubmit'])) {
    $username = $_POST['username'];
    $pass = md5($_POST['pass']);

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$pass'");
    $data = mysqli_fetch_array($cek);
    $result = mysqli_num_rows($cek);

    if ($result == 1) {
        $_SESSION['user'] = $data['username'];
        $_SESSION['iduser'] = $data['id'];
        $_SESSION['level'] = $data['level'];
        header('location:index.php');
        exit();
    } else {
        $error = 'Username atau password tidak valid!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: "Times New Roman", Times, serif;
            background: linear-gradient(135deg, #3b82f6, #4338ca);
        }

        .form-login {
            background: #fff;
            padding: 30px 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .form-login h1 {
            margin-bottom: 25px;
            font-size: 24px;
            color: #000000;
        }

        .form-control {
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #6366f1;
            border: none;
            margin-bottom: 10px;
        }

        .alert {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <form method="post" class="form-login text-center">
        <h1>Welcome</h1>

        <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
        <input type="password" name="pass" class="form-control" placeholder="Password" required>
        <input type="submit" name="btnSubmit" class="btn btn-primary" value="Login">

        <a href="../" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
