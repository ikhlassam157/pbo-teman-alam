<?php
require_once "./config/Koneksi.php";
require_once "./config/User.php";

$database = new Database();
$conn = $database->getConnection();

$produk = new Produk($conn);
$tampil = $produk->getAll();
?>
<section id="product" class="product">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Produk Yang Tersedia</h1>
                <div class="fitur d-flex justify-content-between gap-5 w-100" style="margin: 25px 0 20px">
                    <button class="filter d-flex gap-1">
                        <i class="bi bi-funnel-fill"></i>FILTER
                    </button>
                    <form method="" class="search w-100">
                        <input type="text" placeholder="Cari produk..." />
                        <button type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="kategori d-flex align-items-center gap-5">
                    <h5 class="m-0">Kategori:</h5>
                    <button class="active">Tas</button>
                    <button>Tas</button>
                    <button>Tas</button>
                </div>
            </div>
            <div class="col-12">
                <div class="product-list" style="margin: 2rem 0">
                    <div class="grid grid-cols-4 text-center">
                        <?php if($tampil->num_rows > 0){
                            while($data = $tampil->fetch_assoc()){ ?>

                            <div class="item position-relative" id="item">

                                <div class="item-detail px-5 py-5">
                                    <div>
                                        <h3 class="fw-bold"><?= $data['nama'] ?></h3>
                                        <h5 class="opacity-75 fw-regular">Rp. <?= $data['harga'] ?>/Kegiatan</h5>
                                    </div>
                                    <div class="position-absolute d-flex justify-content-between gap-4" style="left: 15px; right: 15px; bottom: 15px">
                                        <a href="
                                            <?= (isset($_SESSION['user']) ?  './user/cart.php' : './auth/login.php') ?>">
                                            <button class="cart-item"><i class="bi bi-bag-fill"></i></button>
                                        </a>
                                        <a href="
                                            <?= (isset($_SESSION['user']) ?  './user/order.php' : './auth/login.php') ?>" class="w-100">
                                            <button class="sewa text-center w-100">Sewa Sekarang</button>
                                        </a>
                                    </div>
                                </div>

                                <img
                                src="assets/img/<?= $data['foto']; ?>"
                                alt=""
                                />
                            </div>

                            <?php } ?>
                        <?php } else {
                            echo "Tidak ada data";
                        } ?>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>