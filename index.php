<?php
session_start();

// if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin') {
//     header('Location: ./admin/dashboard.php');
//     exit;
// }
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Teman Alam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body
    data-bs-spy="scroll"
    data-bs-target="#navbarUtama"
    data-bs-offset="80"
    tabindex="0"
  >
    <?php 
        include "components/navbar.php"; 
        include "sections/home.php"; 
        include "sections/product.php"; 
        include "sections/about.php"; 
        include "sections/contact.php"; 
        include "components/footer.php"; 
    ?>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <script>
        const items = document.querySelectorAll(".item");

        items.forEach(function (item) {
            const itemDetail = item.querySelector(".item-detail");

            item.addEventListener("mouseenter", function () {
                itemDetail.classList.add("show");
            });

            item.addEventListener("mouseleave", function () {
                itemDetail.classList.remove("show");
            });
        });
    </script>
  </body>
</html>
