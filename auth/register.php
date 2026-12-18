<?php
session_start();

require_once '../config/Koneksi.php';
require_once '../config/Auth.php';

$error = '';

if (isset($_POST['register'])) {
    $database = new Database();
    $conn = $database->getConnection();
    $auth = new Auth($conn);

    $hasil = $auth->register(
        $_POST['username'],
        $_POST['pass'],
        $_POST['email'],
        $_POST['name'],
        $_POST['no_hp']
    );

    if ($hasil === 'exists') {
        $error = "Username sudah digunakan!";
    } elseif ($hasil === 'success') {
        echo "<script>alert('Daftar berhasil! Silahkan masuk'); window.location.href = 'login.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mendaftar!'); window.location.href = 'daftar.php';</script>";
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../assets/css/auth.css">
    <body>

        <div class="d-flex justify-content-center align-items-center" style="height: 100vh" >
            <form action="" method="post" class="shadow shadow-md text-center">
                <a href="../index.php"><i class="bi bi-arrow-left-circle-fill back"></i></a>
                <img
                    src="../assets/img/logo.png"
                    alt=""
                    height="100"
                    class="my-4"
                    style="filter: brightness(0)"
                />
                <div class="text-start">
                    <label for="">Username</label><br />
                    <input type="text" name="username" required/>
                </div>
                <div class="text-start position-relative">
                    <label for="">Password</label><br />
                    <input type="password" id="pass" />
                    <i class="bi bi-eye-slash-fill pass" onclick="password()"></i>
                </div>
                <div class="text-start">
                    <label for="">Nama Lengkap</label><br />
                    <input type="text" name="name" required/>
                </div>
                <div class="text-start">
                    <label for="">Email</label><br />
                    <input type="email" name="email"/>
                </div>
                <div class="text-start">
                    <label for="">No HP</label><br />
                    <input type="text" name="no_hp"/>
                </div>
                <button
                    type="submit"
                    class="text-white fw-bold mt-4 mb-3"
                    style="background-color: #123f36"
                    name="register">
                    Buat
                </button>
                <?php if($error) echo "<p style='color: red; font-size: 14px;'>$error</p>"; ?>
                <span class="fw-medium">Sudah punya akun?<a href="login.php">klik disini</a></span
                >
            </form>
        </div>

        <script src="../assets/js/auth.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  </body>
</html>