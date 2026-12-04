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
            <a href="">Tas</a>
            <a href="">Sepatu</a>
            <a href="">Jaket</a>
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
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td><img
                        src="https://i.pinimg.com/1200x/28/75/bc/2875bca55f96dd7a5596b5d832f4a31f.jpg"
                        alt=""
                        width="50"
                        height="50"
                        class="rounded rounded-2 object-fit-cover"/>
                    </td>
                    <td>Tas Carier Eiger</td>
                    <td>Tas</td>
                    <td>Berkualitas</td>
                    <td>Rp. 125.000</td>
                    <td>7</td>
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
