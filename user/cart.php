<?php
session_start();

if(!isset($_SESSION['user'])){
  header('location: ../index.php');
};

$nav = "Keranjang";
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
          <h1 class="m-0 fw-bold">Keranjang</h1>
          <div class="d-flex justify-content-between align-items-center my-4">
            <div class="fitur d-flex gap-4">
              <form
                method=""
                class="search position-relative"
                style="width: 300px"
              >
                <input type="text" />
                <button type="submit">
                  <i class="bi bi-search"></i>
                </button>
              </form>
              <button class="filter d-flex gap-1">
                <i class="bi bi-funnel-fill"></i>FILTER
              </button>
            </div>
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
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrJlBYgvxGLdaR7tq6n1Ns6EQyF-8-AudTStW1zHJwJw&s" alt="" width="50" height="50"></td>
                    <td>Tas Carier</td>
                    <td>Tas</td>
                    <td>Rp. 125.000</td>
                    <td>3</td>
                    <td>
                        <button class="btn btn-danger">
                            <i class="bi bi-trash-fill hapus"></i>
                        </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
