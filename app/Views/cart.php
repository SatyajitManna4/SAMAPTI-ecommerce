<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #212121;
        }
        .navbar {
            background-color: #2874f0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            height: 56px;
            padding: 0 24px;
            display: flex;
            align-items: center;
        }
        .nav-wrapper {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .back-link {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
        }
        .back-link:hover {
            color: #e0e0e0;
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
        .fk-card {
            background-color: #ffffff;
            border-radius: 2px;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.12);
        }
        .cart-item {
            padding: 24px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }
        .cart-item-img {
            width: 110px;
            height: 110px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #c2c2c2;
            background: #ffffff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            color: #212121;
        }
        .qty-btn:hover {
            background: #f5f5f5;
        }
        .qty-box {
            width: 42px;
            height: 28px;
            border: 1px solid #c2c2c2;
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .remove-btn {
            background: none;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            color: #212121;
            text-transform: uppercase;
            padding: 0;
            cursor: pointer;
            text-decoration: none;
        }
        .remove-btn:hover {
            color: #2874f0;
        }
        .place-order-bar {
            padding: 16px 24px;
            background: #ffffff;
            box-shadow: 0 -2px 10px 0 rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: flex-end;
        }
        .place-order-btn {
            background-color: #fb641b;
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 2px;
            padding: 14px 48px;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2);
        }
        .place-order-btn:hover {
            background-color: #e85811;
            color: #ffffff;
        }
        .price-header {
            padding: 14px 24px;
            border-bottom: 1px solid #f0f0f0;
            color: #878787;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
        }
        .price-body {
            padding: 20px 24px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        .coupon {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        .fee {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        .delivery {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            border-top: 1px dashed #e0e0e0;
            border-bottom: 1px dashed #e0e0e0;
            padding: 16px 0;
            font-weight: 700;
            font-size: 1.15rem;
        }
        .savings-text {
            color: #388e3c;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 14px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-wrapper">
            <a href="<?= base_url('/') ?>" class="back-link">&larr; Continue Shopping</a>
            <?php if (!session()->has('user_id')): ?>
                <a href="<?= base_url('login') ?>" title="Sign In" class="text-white text-decoration-none fw-semibold">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container py-4">
        <?php if (session()->getFlashdata('orderSuccess')): ?>
            <div class="alert alert-success rounded-1 mb-3">
                <?= esc(session()->getFlashdata('orderSuccess')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-1 mb-3">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="fk-card">
                    <div class="p-3 border-bottom fw-bold fs-6">
                        My Cart (<?= (int) ($totalQty ?? count($cart ?? [])) ?>)
                    </div>

                    <?php if (empty($cart)): ?>
                        <div class="text-center py-5 px-3">
                            <h5 class="fw-bold">Your cart is empty!</h5>
                            <p class="text-muted small mb-3">Add items to it now.</p>
                            <a href="<?= base_url('/') ?>" class="btn btn-primary px-4 rounded-1" style="background-color: #2874f0;">Shop Now</a>
                        </div>
                    <?php else: ?>
                        <?php 
                            $totalAmount = 0;
                            $totalItems = 0;
                        ?>
                        <?php foreach ($cart as $id => $item): ?>
                            <?php 

                                $name  = $item['name'] ?? $item['product_name'] ?? 'Product';
                                $price = $item['price'] ?? 0;
                                $qty   = $item['quantity'] ?? $item['qty'] ?? 1;
                                $image = $item['image'] ?? $item['product_image'] ?? '';

                                $subtotal = $price * $qty;
                                $totalAmount += $subtotal;
                                $totalItems += $qty;

                                $imgSrc = (strpos($image, 'http') === 0) ? $image : base_url('uploads/' . $image);
                            ?>
                            <div class="cart-item">
                                <img src="<?= esc($imgSrc) ?>" class="cart-item-img" alt="<?= esc($name) ?>">

                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1"><?= esc($name) ?></h6>
                                    <p class="fw-bold fs-5 mb-2">₹<?= number_format($price, 2) ?></p>

                                    <div class="d-flex align-items-center gap-4 mt-3">
                                        <div class="d-flex align-items-center">
                                            <form action="<?= base_url('cart/update') ?>" method="POST" class="d-inline" data-ajax data-ajax-reload="true">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= esc($item['id'] ?? $id) ?>">
                                                <input type="hidden" name="action" value="decrease">
                                                <button type="submit" class="qty-btn">-</button>
                                            </form>
                                            <span class="qty-box"><?= esc($qty) ?></span>
                                            <form action="<?= base_url('cart/update') ?>" method="POST" class="d-inline" data-ajax data-ajax-reload="true">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= esc($item['id'] ?? $id) ?>">
                                                <input type="hidden" name="action" value="increase">
                                                <button type="submit" class="qty-btn">+</button>
                                            </form>
                                        </div>
                                        <form action="<?= base_url('cart/remove') ?>" method="POST" class="d-inline" data-ajax data-ajax-reload="true">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= esc($item['id'] ?? $id) ?>">
                                            <button type="submit" class="remove-btn">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div class="place-order-bar">
                            <form action="<?= base_url('cart/order') ?>" method="POST" data-ajax>
                                <?= csrf_field() ?>
                                <button type="submit" class="btn place-order-btn">Place Order</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($cart)): ?>
                <div class="col-lg-4">
                    <div class="fk-card">
                        <div class="price-header">Price Details</div>
                        <div class="price-body">
                            <div class="price-row">
                                <span>Total MRP  (<?= $totalItems ?> <?= $totalItems > 1 ? 'items' : 'item' ?>)</span>
                                <span>₹<?= number_format($totalAmount, 2) ?></span>
                            </div>
                            <div class="coupon">
                                <span>Coupon Discount</span>
                                <span>
                                    <a href="<?= base_url('Apply Coupon') ?>" title="Apply Coupon" class="text-pink text-decoration-none fw-semibold">
                                        Apply Coupon
                                    </a>
                                </span>   
                            </div>
                            <div class="fee">
                                <span>Platform Fee
                                <a href="<?= base_url('Know More') ?>" title="Know More" class="text-pink text-decoration-none fw-bold" style= 'font-size: x-small;'>
                                    Know More
                                </a>
                                </span>
                                <span>₹0</span>
                            </div>
                            <div class="delivery">
                                <span>Delivery Charge</span>
                                <span>Free</span>
                            </div>
                            <hr>
                            <div class="price-row">
                                <span> Total Amount </span>
                                <span>₹<?= number_format($totalAmount, 2) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<script src="<?= base_url('js/ajax.js') ?>"></script>
</body>
</html>  
  