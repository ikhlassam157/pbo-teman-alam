<?php
session_start();

if(!isset($_SESSION['user'])){
  header('location: ../index.php');
};

$nav = "Profile";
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
          <h1 class="m-0 fw-bold">Pesanan</h1>
          <span class="text-muted small">Halo, Username</span>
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
            <input type="text" />
          </div>
          <div class="profile-data">
            <label for="">Telepon</label><br />
            <input type="text" />
          </div>
          <div class="profile-data">
            <label for="">Alamat</label><br />
            <textarea name="" id=""></textarea>
          </div>
          <div class="profile-data">
            <label for="">Username</label><br />
            <input type="text" />
          </div>
          <div class="profile-data">
            <label for="">Email</label><br />
            <input type="email" />
          </div>
          <div class="profile-data">
            <label for="">Password</label><br />
            <input type="password" />
          </div>
          <button
            type="submit"
            class="text-white fw-bold my-4"
            style="background-color: #123f36"
          >
            Simpan
          </button>
        </form>
      </main>
    </div>

    <?php include "../components/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
