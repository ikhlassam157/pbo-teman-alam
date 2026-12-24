<?php
session_start();

require_once '../config/Koneksi.php';
require_once '../config/User.php';

if(!isset($_SESSION['user'])){
  header('location: ../index.php');
};

$user = $_SESSION['user'];

$nav = "Profile";

if(isset($_POST['update'])){
  $database = new Database();
  $conn = $database->getConnection();
  $profil = new Profile($conn);

  $update = $profil->updateProfile(
          $_POST['nama'], 
          $_POST['no_hp'], 
          $_POST['alamat'],
          $_POST['username'],
          $_POST['email'],
          $_POST['password'],
          $user['id_user']
          );

  if($update === "success") {
    $result = $conn->query("SELECT * FROM user WHERE id_user = '{$user['id_user']}'");
    if ($result->num_rows > 0) {
        $_SESSION['user'] = $result->fetch_assoc();
    }
    echo "<script>
          alert('Profil diperbarui');
          window.location = 'profile.php'
          </script>";
    exit;
  } 
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  </head>
  <link rel="stylesheet" href="../assets/css/user.css">
  <body>
    <div class="d-flex flex-row">
      <?php include "../components/sidebar.php" ?>

      <main class="main-content p-5">
        <div class="d-flex justify-content-between align-items-center">
          <h1 class="m-0 fw-bold">Profil</h1>
          <span class="text-muted small">Halo, <?= $user['username']; ?></span>
        </div>
        <img
          src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
          alt=""
          width="100"
          height="100"
          class="my-4"
        />
        <form action="" method="post" style="width: 450px">
          <div class="profile-data">
            <label for="">Nama Lengkap</label><br />
            <input type="text" name="nama" value="<?= $user['nama_lengkap']; ?>"/>
          </div>
          <div class="profile-data">
            <label for="">Telepon</label><br />
            <input type="text" name="no_hp" value="<?= $user['no_hp'] ?>"/>
          </div>
          <div class="profile-data">
            <label for="">Alamat</label><br />
            <textarea name="alamat"><?= $user['alamat']; ?></textarea>
          </div>
          <div class="profile-data">
            <label for="">Username</label><br />
            <input type="text" name="username" value="<?= $user['username']; ?>"/>
          </div>
          <div class="profile-data">
            <label for="">Email</label><br />
            <input type="email" name="email" value="<?= $user['email']; ?>"/>
          </div>
          <div class="profile-data position-relative">
            <label for="">Password</label><br />
            <input type="password" name="password" id="pass" value="<?= $user['password']; ?>"/>
            <i class="bi bi-eye-slash-fill pass" onclick="password()"></i>
          </div>
          <button
            type="submit"
            class="text-white fw-bold my-4"
            style="background-color: #123f36"
            name="update"
          >
            Simpan
          </button>
        </form>
      </main>
    </div>

    <?php include "../components/footer.php"; ?>
    <script src="../assets/js/auth.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
