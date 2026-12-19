<?php
session_start();

require_once '../config/Koneksi.php';
require_once '../config/Auth.php';

$error = '';

if (isset($_POST['login'])) {
    $database = new Database();
    $conn = $database->getConnection();
    $auth = new Auth($conn);

    $role = $auth->login($_POST['username'], $_POST['password']);

    if ($role === 'user') {
        header('Location: ../index.php');
        exit;
    } else if ($role === 'admin') {
        header('Location: ../admin/dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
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
                    <input type="password" name="password" id="pass" />
                    <i class="bi bi-eye-slash-fill pass" onclick="password()"></i>
                </div>
                <button 
                    type="submit"
                    class="text-white fw-bold my-4" 
                    style="background-color: #123f36" 
                    name="login">
                    Masuk
                </button>
                <?php if($error) echo "<p style='color: red; font-size: 14px;'>$error</p>"; ?>
                <span class="fw-medium">Belum punya akun?<a href="register.php">klik disini</a></span>
            </form>
        </div>

        <script src="../assets/js/auth.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  </body>
</html>