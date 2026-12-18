<?php
session_start();

$nav = "Dashboard";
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
  <link rel="stylesheet" href="../assets/css/admin.css">
  <body>
    <div class="d-flex flex-row">
      <?php include "../components/sidebar.php" ?>

      <main class="main-content p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="mb-0 fw-bold">Dashboard</h1>
          <span class="text-muted small">Halo, Admin</span>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Total Pesanan</h6>
                <h3 class="fw-bold fs-1 mb-0">24</h3>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Total Produk</h6>
                <h3 class="fw-bold fs-1 mb-0">118</h3>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="card border-0 shadow-sm py-2 text-center">
              <div class="card-body">
                <h6 class="text-muted">Total Pengguna</h6>
                <h3 class="fw-bold fs-1 mb-0">4</h3>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex align-items-center w-100 gap-5 my-5">
          <h3 class="fw-bold m-0 text-nowrap">Daftar Pesanan</h3>
          <form method="" class="search w-100 position-relative">
            <input type="text" />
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
                    <th>Penyewa</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>Ikhlas</td>
                    <td>04 Desember 2026</td>
                    <td>07 Desember 2026</td>
                    <td>Rp. 125.000</td>
                    <td>Menunggu Konfirmasi</td>
                    <td>
                      <button class="btn btn-success">
                        <i class="bi bi-pen-fill"></i>
                      </button>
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
