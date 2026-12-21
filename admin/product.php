<?php
session_start();
//cek hanya admin yang bisa akses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$nav = "Produk";

require_once '../models/Produk.php';
$produkObj = new Produk();

if (isset($_POST['submit_produk'])) {
    $aksi = $_POST['aksi'] ?? 'tambah';

    if ($aksi === 'edit') {
        $hasil = $produkObj->editProduk($_POST, $_FILES);
    } else {
        $hasil = $produkObj->tambahProduk($_POST, $_FILES);
    }

    $_SESSION['flash'] = $hasil;
    header("Location: product.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $hasil = $produkObj->hapusProduk($_GET['hapus']);
    $_SESSION['flash'] = $hasil;
    header("Location: product.php");
    exit;
}

$kategoriAktif  = $_GET['kategori'] ?? 'Semua';
$keywordCari    = trim($_GET['cari'] ?? '');

$daftarKategori = $produkObj->getKategoriList();
$status = $produkObj->getStatus();
$daftarProduk   = $produkObj->getAllProduk($kategoriAktif, $keywordCari);

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  </head>
  <link rel="stylesheet" href="../assets/css/admin.css">
  <body>
    <!-- Popup -->
    <div id="modalProduk" class="modal-overlay" style="display: none">
      <div class="modal-box">
        <h2 id="modalJudul" class="fw-bold">Tambah Produk</h2>

        <form action="product.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id_produk" id="input_id_produk" />
          <input type="hidden" name="aksi" id="input_aksi" value="tambah" />

          <label>Nama Produk</label><br />
          <input type="text" name="nama" id="input_nama" required />

          <div class="grid-2-kolom">
            <div>
              <label>Kategori</label>
              <select name="kategori" id="input_kategori" required>
                <option value="" disabled selected>Pilih Kategori</option>
                <?php foreach ($daftarKategori as $kat) : ?>
                  <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="input_foto">Foto <small id="label_foto_opsional" class="text-muted fw-normal"></small></label>
              <input
                type="file"
                name="foto"
                id="input_foto"
                accept="image/jpeg,image/png,image/webp"
              />
            </div>
          </div>

          <div class="grid-2-kolom">
            <div>
              <label>Status</label>
              <select name="status" id="input_status">
                <option value="" disabled selected>Pilih Status</option>
                <?php foreach ($status as $s) : ?>
                  <option value="<?= htmlspecialchars($s); ?>"><?= ($s === 0) ? "Tidak Tersedia" : "Tersedia"; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label>Harga Sewa</label>
              <input type="number" name="harga" id="input_harga" required />
            </div>
          </div>

          <label>Deskripsi</label><br />
          <textarea name="deskripsi" id="input_deskripsi" rows="4"></textarea>

          <button type="submit" name="submit_produk" class="btn-kirim">
            Kirim
          </button>
        </form>
      </div>
    </div>

    <div class="d-flex flex-row">
      <?php include "../components/sidebar.php" ?>

      <main class="main-content p-5">
        <div class="d-flex justify-content-between align-items-center">
          <h1 class="m-0 fw-bold">Produk</h1>
          <span class="text-muted small">Halo, Admin</span>
        </div>

       <!-- Notifikasi Berhasil / Gagal -->
        <?php if (isset($_SESSION['flash'])) : ?>
          <div class="alert alert-<?= $_SESSION['flash']['status'] ? 'success' : 'danger'; ?> alert-dismissible fade show mt-3 mb-0" role="alert">
            <?= htmlspecialchars($_SESSION['flash']['pesan']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

                <!-- Filter Kategori & Pencarian -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-4">
          <div class="status d-flex flex-wrap gap-1">
            <?php
              $tabs = array_merge(['Semua'], $daftarKategori);
              foreach ($tabs as $tab) :
                $isActive = ($kategoriAktif === $tab) ? 'active' : '';
                $urlTab   = 'product.php?kategori=' . urlencode($tab) . ($keywordCari !== '' ? '&cari=' . urlencode($keywordCari) : '');
            ?>
              <a href="<?= $urlTab; ?>" class="<?= $isActive; ?>"><?= htmlspecialchars($tab); ?></a>
            <?php endforeach; ?>
          </div>

         <div class="fitur d-flex gap-3">
            <form method="GET" action="product.php" class="search position-relative" style="width: 280px">
              <?php if ($kategoriAktif !== 'Semua') : ?>
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategoriAktif); ?>">
              <?php endif; ?>
              <input type="text" name="cari" placeholder="Cari produk..." value="<?= htmlspecialchars($keywordCari); ?>" />
              <button type="submit">
                <i class="bi bi-search"></i>
              </button>
            </form>
            <button class="filter d-flex gap-1" onclick="bukaModalTambah()">
              +Tambah Data
            </button>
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
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (count($daftarProduk) > 0) : ?>
                    <?php $no = 1; foreach ($daftarProduk as $row) : ?>
                      <?php
                        $pathFoto = '../assets/img/produk/' . $row['foto'];
                        $srcFoto  = (!empty($row['foto']) && file_exists($pathFoto)) ? $pathFoto : '../assets/img/logo.png';
                      ?>
                      <tr>
                        <td><?= $no++; ?></td>
                        <td>
                          <img
                            src="<?= htmlspecialchars($srcFoto); ?>"
                            alt="<?= htmlspecialchars($row['nama']); ?>"
                            width="50"
                            height="50"
                            class="rounded rounded-2 object-fit-cover"
                          />
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle"><?= htmlspecialchars($row['kategori']); ?></span></td>
                        <td style="max-width: 260px;" class="text-truncate" title="<?= htmlspecialchars($row['deskripsi']); ?>">
                          <?= htmlspecialchars($row['deskripsi']); ?>
                        </td>
                        <td class="text-nowrap">Rp. <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= ($row['status'] == 0) ? "Tidak Tersedia" : "Tersedia"; ?></td>
                        <td class="text-nowrap">
                          <button
                            type="button"
                            class="btn btn-success"
                            onclick="bukaModalEdit(this)"
                            data-id="<?= (int) $row['id_produk']; ?>"
                            data-nama="<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>"
                            data-kategori="<?= htmlspecialchars($row['kategori'], ENT_QUOTES); ?>"
                            data-status="<?= (int) $row['status'] ?>"
                            data-harga="<?= (int) $row['harga']; ?>"
                            data-deskripsi="<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>"
                          >
                            <i class="bi bi-pen-fill"></i>
                          </button>
                          <a
                            href="product.php?hapus=<?= (int) $row['id_produk']; ?>"
                            class="btn btn-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;"
                            onclick="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars(addslashes($row['nama']), ENT_QUOTES); ?>?')"
                          >
                            <i class="bi bi-trash-fill hapus"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else : ?>
                    <tr>
                      <td colspan="8" class="text-center py-4 text-muted">
                        Data produk tidak ditemukan.
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="../assets/js/produact.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
