<?php
$products  = $products ?? [];
$cartCount = $cartCount ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Featured Products</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <style>
    body {
      background-color: #f1f3f6;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
    }
    .navbar {
      background-color: #2874f0;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      height: 56px;
      padding: 0 24px;
      display: flex;
      align-items: center;
    }
    .nav-right-icons {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 14px;
    }
    .nav-logo-link {
      position: relative;
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      transition: transform 0.2s ease;
    }
    .nav-logo-link:hover {
      transform: scale(1.08);
    }
    .nav-logo-img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      background-color: #ffffff;
      padding: 2px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }
    .cart-badge {
      position: absolute;
      top: -5px;
      right: -7px;
      background-color: #ff6161;
      color: #ffffff;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 10px;
      border: 1px solid #ffffff;
    }

    .product-grid {
      display: grid;
      padding: 0 70px 0 70px;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      grid-auto-rows: 1fr;
      gap: 24px;
    }
    .product-item {
      min-width: 0;
    }
    @media (max-width: 768px) {
      .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }
    @media (max-width: 480px) {
      .product-grid {
        grid-template-columns: 1fr;
      }
    }
    .product-box {
      box-sizing: border-box;
      background-color: #ffffff;
      border: 1px solid #e0e0e0;
      border-radius: 4px;
      padding: 20px;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .product-box:hover {
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
      transform: translateY(-3px);
    }
    .product-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #212121;
      margin-bottom: 14px;
    }
    .product-img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      border-radius: 4px;
      margin-bottom: 14px;
    }
    .product-desc {
      font-size: 0.9rem;
      color: #666666;
      flex-grow: 1;
      margin-bottom: 14px;
    }
    .product-price {
      font-size: 1.35rem;
      font-weight: 700;
      color: #212121;
      margin-bottom: 14px;
    }
    .cart-btn {
      background-color: #ff9f00;
      color: #ffffff;
      font-weight: 600;
      border: none;
      border-radius: 2px;
      padding: 10px;
      width: 100%;
      transition: background-color 0.2s;
    }
    .cart-btn:hover {
      background-color: #f39700;
      color: #ffffff;
    }
  </style>
</head>
<body>

 
<nav class="navbar">
  <h2>E-Cart</h2>
    <div class="nav-right-icons">
        <?php if (!session()->has('user_id')): ?>

            <a href="<?= base_url('login') ?>" class="nav-logo-link" title="Sign In">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQviDwAhQziIC7799R1Ll4STmKmtAbEIGh0mXheu8m7Ng&s=10" class="nav-logo-img" alt="Login">
            </a>
        <?php else: ?>
            
            <a href="<?= base_url('logout') ?>" class="btn btn-light btn-sm fw-semibold px-3 rounded-1" style="color: #2874f0;" title="Logout">
               <button> Logout </button>
            </a>
        <?php endif; ?>

        <a href="<?= base_url('cart') ?>" class="nav-logo-link" title="Cart">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDEldb2UlkPAICqO_-EPjEkEZx5wXGloY4gy6Kax90HQ&s=10" class="nav-logo-img" alt="Cart">
            <?php if (!empty($cartCount) && $cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
             <?php endif; ?>
        </a>

    </div>
</nav>

  <div class="container py-5" id="featured-products">
    <h2 class="fs-4 fw-bold mb-4 text-dark" style='padding: 0 70px 0 70px;'>Products</h2>
    
    <?php if (empty($products)): ?>
      <div class="alert alert-warning">
        No products found. Run <code>php spark db:seed ProductSeeder</code> to populate your database.
      </div>
    <?php else: ?>
      <div class="product-grid">
        
        <?php foreach ($products as $product): ?>
          <div class="product-item">
            <div class="product-box">
              <img src="<?= esc($product['product_image']) ?>" class="product-img" alt="<?= esc($product['product_name']) ?>">
              <h3 class="product-title"><?= esc($product['product_name']) ?></h3>
              <p class="product-desc"><?= esc($product['product_description'] ?? '') ?></p>
              <div class="product-price">₹<?= number_format((float) $product['price']) ?></div>
              <form action="<?= base_url('cart/add') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc($product['id']) ?>">
                <button type="submit" class="btn cart-btn">Add to Cart</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    <?php endif; ?>
  </div>

</body>
</html>
