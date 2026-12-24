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
$sortFilter = $_GET['sort'] ?? 'asc';
$nextSort = ($sortFilter === 'asc') ? 'desc' : 'asc';

$tampil = $pesanan->getAllPesanan($user['id_user'], $keywordCari, $statusFilter, $sortFilter);


$nav = "Pesanan";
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
          <span class="text-muted small">Halo, <?= $user['username']; ?></span>
        </div>

        <div class="d-flex justify-content-between align-items-center my-4">
          <div class="status">
            <a href="order.php" class="<?= ($statusFilter == '') ? 'active' : ''; ?>">Semua</a>
            <a href="?status=Menunggu konfirmasi" class="<?= ($statusFilter == 'Menunggu konfirmasi') ? 'active' : ''; ?>">Diproses</a>
            <a href="?status=Dipinjam" class="<?= ($statusFilter == 'Dipinjam') ? 'active' : ''; ?>">Dipinjam</a>
            <a href="?status=Selesai" class="<?= ($statusFilter == 'Selesai') ? 'active' : ''; ?>">Selesai</a>
            <a href="?status=Terlambat" class="<?= ($statusFilter == 'Terlambat') ? 'active' : ''; ?>">Terlambat</a>
          </div>
          <div class="fitur d-flex gap-4">
            <form
              method="get"
              class="search position-relative"
              style="width: 300px"
            >
              <input type="text" name="cari" placeholder="Cari produk..." value="<?= htmlspecialchars($keywordCari); ?>" />
              <button type="submit">
                <i class="bi bi-search"></i>
              </button>
            </form>
            <a href="?sort=<?= $nextSort; ?>" class="filter text-decoration-none d-flex gap-1">
              <i class="bi bi-funnel-fill"></i>
              SORT (<?= ($sortFilter === 'desc') ? 'Z-A' : 'A-Z'; ?>)
            </a>
          </div>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Tanggal Dikembalikan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <?php if ($statusFilter == 'Terlambat') { ?>
                        <th>Denda</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php if(!empty($tampil)){ 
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
                    <td><?= $data['status_pesanan'] ?></td>
                    <?php if ($statusFilter == 'Terlambat') { ?>
                        <td>Rp. <?= $data['denda'] ?></td>
                    <?php } ?>
                  </tr>
                    <?php } ?>
                  <?php } else { ?>
                    <tr><td colspan='<?= ($statusFilter == 'Terlambat') ? 9 : 8; ?>' class='text-center'>Tidak ada data</td></tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <?php include "../components/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
