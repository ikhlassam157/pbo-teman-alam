<nav id="navbarUtama" class="navbar navbar-expand py-3">
    <div class="container justify-content-between">
        <a class="navbar-brand" href="#">
            <img src="assets/img/logo.png" alt="" width="70"/>
        </a>
        <div class="nav-list">
            <div class="nav navbar-nav">
                <a class="nav-link active" aria-current="page" href="#home">Home</a>
                <a class="nav-link" href="#product">Produk</a>
                <a class="nav-link" href="#about">Tentang Kami</a>
                <a class="nav-link" href="#contact">Kontak</a>
            </div>
        </div>
        <div class="user" style="font-size: 15px">
            <div class="login">
                <a href="
                    <?= (isset($_SESSION['user']) ?  './sections/dashboard.php' : './auth/login.php') ?>">
                    <i class="bi bi-person-fill"></i>
                </a>
            </div>
        </div>
    </div>
</nav>