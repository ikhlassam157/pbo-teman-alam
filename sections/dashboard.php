<?php
session_start();

require_once '../config/Koneksi.php';
require_once '../config/User.php';

if(!isset($_SESSION['user']) && $_SESSION['role'] == 'admin'){
  header('location: ../index.php');
};

$user = $_SESSION['user'];

$database = new Database();
$conn = $database->getConnection();

$pesanan = new Pesanan($conn);
$keywordCari = trim($_GET['cari'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$tampil = $pesanan->getAllPesanan($user['id_user'], $keywordCari, $statusFilter);
$tampilTotal = $pesanan->getTotalPesanan($user['id_user']);
$tampilAktif = $pesanan->getPesananAktif($user['id_user']);
$tampilSelesai = $pesanan->getPesananSelesai($user['id_user']);

// Update profil
if(isset($_POST['update'])){
  $profil = new Profile($conn);

  $update = $profil->updateProfile(
          $_POST['nama'], 
          $_POST['telepon'], 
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
          window.location = 'dashboard.php'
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
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link rel="stylesheet" href="../assets/css/user.css" />
  </head>
  <body>

    <nav id="navbarUtama" class="navbar navbar-expand py-2">
      <div class="container justify-content-between">
        <a class="navbar-brand" href="#"
          ><img src="../assets/img/logo.png" alt="" width="70"
        /></a>
        <div class="nav-list">
          <div class="nav navbar-nav">
            <a class="nav-link" href="../index.php#home">Home</a>
            <a class="nav-link" href="../index.php#product">Produk</a>
            <a class="nav-link" href="../index.php#about">Tentang Kami</a>
            <a class="nav-link" href="../index.php#contact">Kontak</a>
          </div>
        </div>
        <div class="user d-flex gap-5" style="font-size: 15px">
          <div class="login">
            <a href="dashboard.php"><i class="bi bi-person-fill"></i></a>
          </div>
        </div>
      </div>
    </nav>

    <div class="d-flex flex-row" style="height: 100vh; padding: 7rem 3rem 3rem">
      <div class="profile d-flex flex-column justify-content-between position-relative text-center rounded-4 p-5 text-white" style="background-color: #123f36; width: 400px">
        <span class="edit">
          <a
            href="#"
            class="btn btn-light fw-bold py-2"
            style="color: #123f36"
            onclick="bukaModalTambah()"
            ><i class="bi bi-pen-fill"></i
          ></a>
        </span>

        <div id="modalProduk" class="modal-overlay" style="display: none">
          <div class="modal-box">
            <h2 id="modalJudul" class="fw-bold text-center" style="color: #123f36">
              Edit Profil
            </h2>

            <form action="" method="POST" enctype="multipart/form-data">

              <label>Nama Lengkap</label><br />
              <input type="text" name="nama" value="<?= $user['nama_lengkap'] ?>"/>

              <label>Username</label><br />
              <input type="text" name="username" value="<?= $user['username'] ?>"/>

              <div class="position-relative">
                <label>Password</label><br />
                <input type="password" name="password" id="pass" value="<?= $user['password'] ?>"/>
                <i class="bi bi-eye-slash-fill pass" onclick="password()"></i>
              </div>

              <label>Email</label><br />
              <input type="email" name="email" value="<?= $user['email'] ?>"/>

              <label>Telepon</label><br />
              <input type="text" name="telepon" value="<?= $user['no_hp'] ?>"/>

              <label>Alamat</label><br />
              <textarea name="alamat" rows="4"><?= $user['alamat'] ?></textarea>

              <button type="submit" name="update" class="btn-edit fw-bold">
                Ubah
              </button>
            </form>
          </div>
        </div>

        <div class="border-bottom">
          <img
            src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
            class="object-fit-cover mt-5"
            alt=""
            width="100"
            height="100"
          />
          <h3 class="mb-2 mt-4 fw-semibold"><?= $user['nama_lengkap'] ?></h3>
          <p class="mb-4">@<?= $user['username'] ?></p>
        </div>
        <div>
          <p><b>Email</b><br /><?= !empty($user['email']) ? htmlspecialchars($user['email']) : "-"; ?></p>
          <p><b>Telepon</b><br /><?= !empty($user['no_hp']) ? htmlspecialchars($user['no_hp']) : "-"; ?></p>
          <p><b>Alamat</b><br /><?= !empty($user['alamat']) ? htmlspecialchars($user['alamat']) : "-"; ?></p>
        </div>
        <div>
          <a href="../auth/logout.php" class="btn btn-light w-100 fw-bold py-2" style="color: #123f36">
            <i class="bi bi-box-arrow-left me-2"></i> Keluar
          </a>
        </div>
      </div>

      <main class="main-content px-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="mb-0 fw-bold">Dashboard</h1>
          <span class="text-muted small">Halo, <?= $user['username']; ?></span>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Total Pesanan</h6>
                <h3 class="fw-bold fs-1 mb-0"><?= $tampilTotal ?></h3>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Pesanan Aktif</h6>
                <h3 class="fw-bold fs-1 mb-0"><?= $tampilAktif ?></h3>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Pesanan Selesai</h6>
                <h3 class="fw-bold fs-1 mb-0"><?= $tampilSelesai ?></h3>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex align-items-center w-100 gap-5 my-5">
          <div class="status">
            <a href="dashboard.php" class="<?= ($statusFilter == '') ? 'active' : ''; ?>">Semua</a>
            <a href="?status=Menunggu konfirmasi" class="<?= ($statusFilter == 'Menunggu konfirmasi') ? 'active' : ''; ?>">Diproses</a>
            <a href="?status=Dipinjam" class="<?= ($statusFilter == 'Dipinjam') ? 'active' : ''; ?>">Dipinjam</a>
            <a href="?status=Selesai" class="<?= ($statusFilter == 'Selesai') ? 'active' : ''; ?>">Selesai</a>
            <a href="?status=Terlambat" class="<?= ($statusFilter == 'Terlambat') ? 'active' : ''; ?>">Terlambat</a>
          </div>
          <form method="" class="search flex-grow-1 position-relative">
            <input type="text" name="cari" placeholder="Cari produk..." value="<?= htmlspecialchars($keywordCari); ?>" />
            <button type="submit">
              <i class="bi bi-search"></i>
            </button>
          </form>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Produk</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Tanggal Dikembalikan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <?php if($statusFilter == "Terlambat" OR $statusFilter == "Selesai"){ ?>
                      <th>Denda</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  if(!empty($tampil)){ 
                    $no = 1;
                    foreach($tampil as $data){  ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td>
                          <img
                            src="../assets/img/<?= $data['foto']; ?>"
                            alt="<?= htmlspecialchars($data['foto']); ?>"
                            width="50"
                            height="50"
                            class="rounded rounded-2 object-fit-cover"
                          />
                        </td>
                        <td><?= $data['nama'] ?></td>
                        <td><?= $data['tgl_sewa'] ?></td>
                        <td><?= $data['tgl_kembali'] ?></td>
                        <td><?= $data['tgl_dikembalikan'] ?? '-' ?></td>
                        <td>Rp. <?= $data['harga'] ?></td>
                        <td class="text-capitalize"><?= $data['status_pesanan'] ?></td>
                        <?php if($statusFilter == "Terlambat" OR $statusFilter == "Selesai"){ ?>
                          <td><?= ($data['denda']) ?? "-" ?></td>
                        <?php } ?>
                      </tr>
                    <?php } ?>
                  <?php } else { ?>
                    <tr><td colspan='<?= ($statusFilter == 'Terlambat' OR $statusFilter == 'Selesai') ? 9 : 8; ?>' class='text-center'>Tidak ada data</td></tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <?php include "../components/footer.php" ?>
    <script src="../assets/js/auth.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const modal = document.getElementById("modalProduk");

      function bukaModalTambah() {
        modal.style.display = "flex";
      }

      window.onclick = function (event) {
        if (event.target == modal) {
          modal.style.display = "none";
        }
      };
    </script>
  </body>
</html>
