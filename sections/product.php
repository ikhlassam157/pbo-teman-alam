<?php
require_once "./config/Koneksi.php";
require_once "./config/User.php";

$database = new Database();
$conn = $database->getConnection();

$produk = new Produk($conn);

$keywordCari = trim($_GET['cari'] ?? '');
$daftarKategori = $produk->getKategoriList();
$kategoriFilter = trim($_GET['kategori'] ?? '');
$sortFilter = $_GET['sort'] ?? 'asc';
$nextSort = ($sortFilter === 'asc') ? 'desc' : 'asc';

$tampil = $produk->getAll($sortFilter, $keywordCari, $kategoriFilter);


?>
<section id="product" class="product">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Produk Yang Tersedia</h1>
                <div class="fitur d-flex gap-5 w-100" style="margin: 25px 0 20px">
                    <a href="?sort=<?= $nextSort; ?>#product" class="filter flex-shrink-0 d-flex gap-1 text-decoration-none">
                        SORT (<?= ($sortFilter === 'desc') ? 'Z-A' : 'A-Z'; ?>)
                    </a>
                    <form method="" class="search flex-grow-1">
                        <input type="text" name="cari" placeholder="Cari produk..." value="<?= htmlspecialchars($keywordCari); ?>" />
                        <button type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="kategori d-flex align-items-center gap-5">
                    <h5 class="m-0">Kategori:</h5>
                    <a href="index.php#product" class="<?= ($kategoriFilter === '') ? 'active' : ''; ?>">Semua</a>
                    <?php foreach($daftarKategori as $kat){ ?>
                        <a href="?kategori=<?= htmlspecialchars($kat) ?>#product" class="<?= ($kategoriFilter === $kat) ? 'active' : ''; ?>">
                            <?= $kat ?>
                        </a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-12">
                <div class="product-list" style="margin: 2rem 0">
                    <?php if(!empty($tampil)){ ?>
                        <div class="grid grid-cols-4 text-center">
                            <?php foreach($tampil as $data){ ?>

                            <div class="item position-relative" id="item">

                                <div class="item-detail px-5 py-5">
                                    <div>
                                        <h3 class="fw-bold"><?= $data['nama'] ?></h3>
                                        <h5 class="opacity-75 fw-regular">Rp. <?= $data['harga'] ?>/Kegiatan</h5>
                                    </div>
                                    <div class="position-absolute" style="left: 20px; right: 20px; bottom: 20px">
                                        <a href="
                                            <?= (isset($_SESSION['user']) ?  './user/order.php' : './auth/login.php') ?>" class="w-100">
                                            <button class="sewa text-center w-100">Sewa Sekarang</button>
                                        </a>
                                    </div>
                                </div>

                                <img
                                src="assets/img/produk/<?= $data['foto']; ?>"
                                alt=""
                                />
                            </div>

                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <div class="text-center">
                            <p>Produk belum tersedia</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>