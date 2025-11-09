<?php
$products = [
    "p1" => [
        "name" => "Kopi Integritas",
        "price" => 10000,
        "img" => "img/signature brew.jpeg",
        "desc" => "Kopi Signature Brew dengan rasanya yang Lembut dan sedikit Asam."
    ],
    "p2" => [
        "name" => "Kopi Transparansi",
        "price" => 10000,
        "img" => "img/cold brew.jpeg",
        "desc" => "Kopi Cold Brew dengan rasanya yang Ringan dan Santai."
    ],
    "p3" => [
        "name" => "Kopi Victim Ganda",
        "price" => 10000,
        "img" => "img/double shot.jpg",
        "desc" => "Kopi Double Shot Espresso dengan rasanya yang Kuat dan pahit."
    ],
    "p4" => [
        "name" => "Kopi Saksi Manis",
        "price" => 10000,
        "img" => "img/kopi susu gula aren.jpg",
        "desc" => "Kopi Susu Gula Aren dengan rasanya yang Manis, Creamy, dengan aroma khas Gula Aren."
    ],
];

function rupiah($angka) {
    return "Rp " . number_format($angka,0,',','.');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KORUPHTOR - Kopi Rupiah Torang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">KORUPHTOR</a>
    <button class="btn btn-outline-secondary ms-auto" id="btnCart" data-bs-toggle="offcanvas" data-bs-target="#cartCanvas" aria-controls="cartCanvas">
      Keranjang (<span id="cartCount">0</span>)
    </button>
  </div>
</nav>
<main class="container" style="padding-top:100px; padding-bottom:60px;">
  <div class="row mb-4">
    <div class="col text-center">
      <h1 class="display-6">Menu KORUPHTOR</h1>
      <p class="text-muted">Kopi Rupiah Torang</p>
    </div>
  </div>
  <div class="row" id="productList">

    <?php foreach($products as $id => $p): ?>
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($p['img']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
          
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="card-text small text-muted"><?= htmlspecialchars($p['desc']) ?></p>

            <div class="mt-auto">
              <p class="fw-bold mb-2"><?= rupiah($p['price']) ?></p>

              <button class="btn btn-primary w-100 add-to-cart-btn"
                data-id="<?= htmlspecialchars($id) ?>"
                data-name="<?= htmlspecialchars($p['name']) ?>"
                data-price="<?= htmlspecialchars($p['price']) ?>"
                data-img="<?= htmlspecialchars($p['img']) ?>">
                Masuk ke Keranjang
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartCanvas" aria-labelledby="cartCanvasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="cartCanvasLabel">Keranjang Saya</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <div class="offcanvas-body d-flex flex-column">
    <div id="cartItems" class="mb-3">
      <p class="text-muted">Keranjang kosong.</p>
    </div>

    <div class="mt-auto">
      <div class="d-flex justify-content-between mb-3">
        <strong>Total:</strong>
        <strong id="cartTotal">Rp 0</strong>
      </div>

      <div class="d-flex gap-2">
        <button id="clearCartBtn" class="btn btn-danger w-100">Kosongkan Keranjang</button>
        <button id="checkoutBtn" class="btn btn-success w-100">Checkout</button>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
