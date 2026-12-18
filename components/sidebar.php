<?php 
$user = $_SESSION['user'];
?>
<aside class="sidebar py-4 d-flex flex-column justify-content-between">
    <div>
        <div class="d-flex align-items-center gap-2 mb-4 px-5 pb-4">
            <i class="bi bi-person-circle fs-1"></i>
            <div>
                <h5 class="m-0"><?= $user['username']; ?></h5>
                <p class="m-0 opacity-75 fw-light"><?= $user['role']; ?></p>
            </div>
        </div>
        <div>
            <ul class="nav flex-column">
                <?php if($user['role'] === 'admin') { ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Dashboard") ? "active" : ""; ?>" href="../admin/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Pesanan") ? "active" : ""; ?>" href="../admin/order.php">Pesanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Produk") ? "active" : ""; ?>" href="../admin/product.php">Produk</a>
                </li>
                <?php } else { ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Pesanan") ? "active" : ""; ?>" href="../user/order.php">Pesanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Keranjang") ? "active" : ""; ?>" href="../user/cart.php">Keranjang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($nav == "Profile") ? "active" : ""; ?>" href="../user/profile.php">Profile</a>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>
    <div class="pt-3 border-top border-secondary mt-4 mx-4">
        <a href="../auth/logout.php" class="btn btn-light w-100 fw-bold py-2" style="color: #123f36"><i class="bi bi-box-arrow-left me-2"></i> Keluar</a>
    </div>
</aside>