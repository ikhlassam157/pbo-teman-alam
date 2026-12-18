<?php
session_start();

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
  <link rel="stylesheet" href="../assets/css/admin.css">
  <body>
    <div class="d-flex flex-row">
      <?php include "../components/sidebar.php" ?>

      <main class="main-content p-5">
        <div class="d-flex justify-content-between align-items-center">
          <h1 class="m-0 fw-bold">Pesanan</h1>
          <span class="text-muted small">Halo, Admin</span>
        </div>

        <div class="d-flex justify-content-between align-items-center my-4">
          <div class="status">
            <a href="" class="active">Semua</a>
            <a href="">Diproses</a>
            <a href="">Dipinjam</a>
            <a href="">Selesai</a>
            <a href="">Terlambat</a>
          </div>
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
