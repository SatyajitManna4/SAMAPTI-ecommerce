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
    .wishlist-badge {
      position: absolute;
      top: -5px;
      right: -7px;
      background-color: #ff6161;
      color: #ffffff;
      font-size: 0.7rem;
      font-weight: 700;
      min-width: 18px;
      text-align: center;
      padding: 1px 5px;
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
    .wishlist-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      margin-top: 8px;
      color: #b12e44;
      border: 1px solid #b32424;
      border-radius: 2px;
      background-color: #ffffff;
      font-weight: 600;
    }
    .wishlist-btn:hover {
      color: #ffffff;
      background-color: #d1232e;
    }
    .wishlist-heart {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      flex-shrink: 0;
    }
    .wishlist-heart svg {
      width: 22px;
      height: 22px;
      fill: currentColor;
    }
    .nav-wishlist-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      color: #c61527;
      background-color: #ffffff;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }
    .nav-wishlist-icon svg {
      width: 22px;
      height: 22px;
      fill: currentColor;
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


        <a href="<?= session('user_id') ? base_url('wishlist') : base_url('login') ?>" 
            class="nav-logo-link" 
            title="<?= session('user_id') ? 'Wishlist' : 'Login to view wishlist' ?>">
            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALAAAACUCAMAAAAEVFNMAAAAb1BMVEX////t7e3s7Ozv7+8AAADu7u7r6+vz8/P+/v74+Pj7+/sFBQXo6OgJCQnKysrT09OKioouLi6QkJDf39+xsbEgICCXl5e+vr5EREQ3NzfZ2dldXV1OTk5ubm63t7cmJiZ/f38ZGRl3d3ekpKRlZWVODrSFAAAOGElEQVR4nO1diZqjIBJGUBGCmsTc9/X+z7jFJWgwMYfd07vL9JeZj67gLxR1wyDkGk8j2zDz+knk+r1uhsPkiSNPepC77oiEyVOOwk0BTpIkBDgx/e0hA+SJI78DHCDHjvwOsO5+CDghhCQBwNBNAoBD5IkjbwMOkWNH3gZsyP8P+FcBG3b6N3g46cHDf09K/C3A2LbUHzLCrt8fsoMce60HuevGUQd5AzD1GnOto7ur/+fI/fnwV4R2vKA3H9Qn9xYhc91ZD/KOJfbJib9mUZiFaAcLeWxOO8gbgJ+TNwCHyb1NFP09wIlpAcAhMSiHJFpUtxFALwkBfkLeBpzck1tFIBsipoUABxSNQqDJ7xDo7nvAWrs1yN0obcBJgNyqWtmeAQ7OsOq/n7IXAONOwCHyVwB3z3AnggDgR+SvzvCf23R/GXDXkGHAneR9ALtRXgacuuabKtR1Cw8BEq6fPCfPPPIGAo8cPSdPPJAoc41hK+wSTL3+xDWsOjj8yRATkdHvacp0r/wrixx5pKi5+mCpJgexHDFJLX+gYW9476HU9avRbfPeo7d5CU+SRlNabcqiKMqyMuaXGa5lXmYcKZ5iGFeKflNVev40+Y/Yw0zMFpftahLLNl9t99NrIeArIcCyk4viOr1tV3NJn69328t1VplH/ABgOrut4nY77i4z/cA7A57MLrujpRvZf6z2M/oFwE+c0BSxYnsHtm67g+AooSmMAZ+CRCAnDg/otwVDKTDpQF5zQhhZ3rofr+ZtUVJGSSotWiAvF/dr0Wi3ZcKCqvYbgCkt9vCMvOPZo5Fa8Mm4zCh8hbBsM53I7lHHFzR/7At4wUEAUzYFThzlXYDl4xW4yZSC1YrYYi1fbxR7jNtqufztccrpB3GJ0KajFKeEVRbpSLU7tH7nktJl7JEHlmM0ym13XjEABlPSAvy2lEgoYD5M7EQZALvb/jRdTMeX23ZiILtfXy6OGcwvjrvbZQxfOO1vO28Y+bk+MJqAZP8S4AgnlF3nahLtnGwXRQWajnHGiBCbQi1/PGrMqEUkP9aLYgNfUE5wJKryuvXWC2T5Fdgi6gXYV80N28MpwwisjIWaCoNgfhWcIyDHOMGCkJRmiFazSW4haND29fLJrKKI04hEQsDKY9AxnIvr3L6f/N4CRYJ4D/XNqYZqfmL8CGhgJFwtkFwKWya9/YbxQ2C2M1ScJj7LGqlxKlBGJRqPHL4Pu1KK6Nzs1HjG4SWgPTN+nJ4J2sNYrchyXq/1cSrUXLXMy1TuGcbK09ljTvjrfCqZFFtR2jYvKaZcLI71C86XXFqjuF5i7/08kM8Ag2TBqFrbpQbdRCjBpD0kTRPQKynYYuUlNqJaftxKKWGSlLYAy3mQ2pAWu1pwrCuElRj7CDDAo3ynEQBH3DLYyyS695phhqXlCIYmWq5rCEvgXCIVdWCGidxllKNb/X47Lq3PZ4CfOaE4ysaWHfKpJQ8GGlQ/ThEdz+VqnMdU8nrIq7ROqHwVNM5HhovG8OL0Q6+ZCl5qPoMRxzRLavIHbj4rgOfnYNg8c/Plr+D9jC6KjyUXnwKGhb5YiXYBBA5wdyAFZM9mu91IkfkkkKIAI3axIvNC6fO4RJKonzDgRKtY9f5raYtHNXlghutQlXZ+LOBOcvmjYsJrKytApSdhwIY8ebLpMGVbI1PPhewfxs0vz8YGvLH6wS3APaUE5pVVAlM2HGA2tnbKhj0D/DignaKTGWpVKSADBbSrlZmWk3lCd0D7WZR+YmTqNaPDpQyo1v1SdJNnKQOvceHeW1trYB6YgY5CzflASZmUCeulFvfkoq95mQGh5Yg9SkKZUJ/ctjfSXiDc9jVPZCpa8JY9DJLpZuzZguN0OMBpygtjrdykUHwFsJdczZjaDEpAMqUUhkrdYvCwjWeyqnRE6J3yA/hiMdF27Y6D1RYA/KXkOFhpYGGptZwUNrL1ltdcHPVCLXg0bDY/4lMNeL58HzDM8DXXM3xlmNLhAIPRzK6a9/KrjtC9U34A23VhXJ0lGCUhwF/iYbCCpc2itvciq3n41fKDDMl10naECXUMJdbAKizOGvCUvy3WYIYN4PwnAOcG8CtyuKmLGoBl+H0wTQeD3wF+o/wAPhbGVlvyocsP+NIAXjDy0JbwpqNtrVFBrE0y8+fjifn1ZvnBzFpZVCTvlh8QdjgbOWxRDJanA4GkxNr5wIIeh22PAAvKCxPmGw8PeGxitQWjDwE/KD+AGS7XeobXTG+Fh+UHpKv8IOzTeeUHMDhba8DrMgy4T/kBJhRvjUNLEec14Cdecxtwj/KDLKPa1423YAjhN918GbXcm5DBEnkz/Cwu8RxwK5ufKU9BPWiPVHztLcDwNL4w45xMGnCY8gMY+2Q8/UWGiXiz/ICAlVoaDT8hDrBpX02OU7O745LJoNt7UoJoJ1T7SFc0oJsPZqHxkCbyme8ClsLAOXW03nTfn+GMOpcuChcp1YAfReCFELQwgNel6h+o/KA0Eei4oCYI36v8oJ4Pr/yA2czrlImoQe+nRPwshJc8xo3iBjerHjlMARZsah6yZfYBFCch8h7lB5a7ziWNkqa1FiLvY142rTVY/vJsdwoPkb+S9uImiqQc8CTx60e+ZA+LhKCbScysqo8Bw1Ke5FAya7nJcEcm7TPAfBOr9FQcnxjP7slfyjVnMMUT8/5rwTqywZ84oYKlJjEq0zIh8tcAA1OcbHZ7cZdc/YbXbLwEeMQJ1RP8PmCY4uhs9vCkaKevvwA40iasjPukYGFl9+SvAs74TM9wHm8HAEzqpNpMVmvxe/LXs/npVldvSFsq4/6QH246Dmb23pYz3Jo18B9k8zErJrZ6YwZi44uAs2xmc17ganQEEV4GLJSVqTfy0YS+vgQYLY825bXgb5Qf2Gc1KgORwISv7biTEt2Rv6iaXakf2kxsEnDNscAeGqeak5fKD6w1U61tcVK+YamyTz40fqRltTnb7axEcK/aSzcdj6tbD2fLFasNC/p0lryneUkI26xsEcj5oDjkm/XDtGbjeFWikM/zCmDpHmTlqq4p00nAbwLWNoWqhJLRVxns+AhwQpjJCWsbQsnfXoAfOKG+3JbsvjMmipRunJIkQB4CHMp2J4TP6pqmeMe1ofvNUwZyg1Y7W+gVn68s+QAwJfSa10VMuw2oI2Zn+EPAdoalkpeI9ZzARI8ZC5D3BMzYWFqsGvCuAguLW5Z4OsOPTsqY2JMaS8nA6mbYDhCfqC1ZbpE/C1XBl8jJleFtq4yZsBLviGw1QlV9pQRStnGytZwHfrRw1uALmw7sG7F3o9wS99pDHIvA2h/XFVYYvQMYia0rGtxjzwbuBfhBQLsdsYd140JW6Fh5dK49hFcC2puj44cxBcVYm5S9ztO9mAMglOmaIpVoBRXyasoAgboY2TeGnUtezDB479H7TOhiXhcErw/g7KeJ6JOUEUkK4x5sVRvIxoXsf/VMaAOwY6FHRfv8kNd8nF+RFA99zEtZY6RSq7aGdKa+5Rl3Q50yMDlzZReCGUBZkvYBnCZMGiR2ccBO5d8A3OfkeIbKrSvUnkZUsMwNGkjdZupgDU3G7lvb0mw27MjfOTne92y+VNO2LnVPCZOaxQPcckKlI8hUyZ51iHa1gMGOfMjLBDK6jWtjYIszz0EPAobdjbeeCKe18PshwByp+RoZc6ty6iro5sMvNzv9grpksfYMv3H7QWjTtW8/AHySI/PYcWSmT1Xd8bA8PcVRaXloFOfjBDnt8oCH+5TQ9JEStlGbsZF7fiN3Vg3YkxKSf7nyNi0PLagf5f0BsVYPia5nfbBEaoElMtZbG7DsW9polzSlUUPvfgL4rtBOt8hTOj55FLHDvGbM88yk8tqaDjpn55psfuCi47R/2qHpmoV2n9UTZIUJhMizGAvpSdCoRQ4i7zqv5e+8AOfiV28/qI5xrb2mlCZpw1rDIqXM+tvypTZ69JZ1Ytds+NsPZFzoZjaTtOkxJVEjkIIpvtTSL76J+9EbgJuj14A9kB8Clr6Y2DsBe4t4M/LD6c0YvzI+KYx++QTww5Jy59P5gD2vS3l6UoXkRrxtK2KTU5nUh8oLNGbSntpzrv7obcBdPp0tKe/pNTcAk0aoCgTt2IpYsOkLG0KWn6WLDMQnJ3l+9/YDWZxvowxKDhgzDD7ViQrdnV+defTLtx/IvA2bxbUomBTIsESxdgfarpRnjajAuzP89qZrxtb4YWSEQRwfZ5IrMjQ71tbZ6CDtNTfDbpTfuv2AoGLlplMWYWXWuxgpxhb/2O0HJOVlbT+OgAHo1YrnPN6VvOnv/v7tB6CaBN2snIV+8oJRqw0VonlesF1+oNvLtx90HbH05yNInjKVgVQhKMsWCnqu1Rtrk/s5C3/6XHfnEcuOFXnvci1aZ3ktYOVdtMtV/5HbwJSnOY5b7WTV2z8ImElnftrEK5MXWfucwzcBf3gFH0AG50Kfhs+VGxJKz/9TdwYqfWGSb8cZ+vcBQ7+N902WnvnwjwKW+AgrFOJ10VAWQ93K+P6msy1KMgoqZMU46agn+EekhG1pRLLN7bbhnbcD/BbgDnLJWKCLKcFdRVjpJ4AbBQI9Lya6J2+UH4CZIY/Ogscc9SF/8WKi7xg/P3j1k1uQP3K5lvfvTzyOPwD4t+5b+9wJ9clDgANe5SdO6Odu/ncBD+fm/9Y1ko/KDwIR+0cnZX7mos4/t+n+HOBPA9oWgSMf+Drfz1IGP0+OOl7wUfmBab90JXUDsGOhD+zhN07dBjbRf+kt5VG/8gNvyO+cHP+B8gPU7VW+esrAkf9P/F8Gfw7wn/sPRP55KfEfWGkyaYh//EEAAAAASUVORK5CYII=" 
            class="nav-logo-img" alt="wishlist">
            <?php if (!empty($wishlistCount) && $wishlistCount > 0): ?>
                    <span class="wishlist-badge" data-wishlist-count><?= $wishlistCount ?></span>
             <?php endif; ?>
        </a> 

        <a href="<?= base_url('cart') ?>" class="nav-logo-link" title="Cart">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDEldb2UlkPAICqO_-EPjEkEZx5wXGloY4gy6Kax90HQ&s=10" class="nav-logo-img" alt="Cart">
            <?php if (!empty($cartCount) && $cartCount > 0): ?>
                    <span class="cart-badge" data-cart-count><?= $cartCount ?></span>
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
              <div class="product-price">₹<?= number_format((float) $product['price']) ?> 
                
              </div>
              <form action="<?= base_url('cart/add') ?>" method="POST" data-ajax>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc($product['id']) ?>">
                <button type="submit" class="btn cart-btn">Add to Cart</button>
              </form>  
              <form action="<?= base_url('wishlist/add') ?>" method="POST" data-ajax>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc($product['id']) ?>">
                <button type="submit" class="btn">
                  <a href="<?= session('user_id') ? base_url('wishlist') : base_url('login') ?>" 
                  class="nav-logo-link" 
                  title="<?= session('user_id') ? 'Wishlist' : 'Login to view wishlist' ?>">
                  <img src="data:image/png;base64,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" 
                  class="nav-logo-img"  alt="wshlist">
                  </a></button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    <?php endif; ?>
  </div>

<script src="<?= base_url('js/ajax.js') ?>"></script>
<script>
  (function () {
    const heartSvg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09A6 6 0 0 1 16.5 3C19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';

    document.querySelectorAll('form[action$="/wishlist/add"]').forEach(function (form) {
      const button = form.querySelector('button[type="submit"]');
      if (!button) return;

      button.className = 'btn wishlist-btn';
      button.innerHTML = '<span class="wishlist-heart">' + heartSvg + '</span><span>Add to Wishlist</span>';
    });

    document.querySelectorAll('.nav-logo-link[title]').forEach(function (link) {
      if (!/wishlist/i.test(link.getAttribute('title'))) return;

      const oldImage = link.querySelector('img');
      if (oldImage) oldImage.remove();

      if (!link.querySelector('.nav-wishlist-icon')) {
        link.insertAdjacentHTML('afterbegin', '<span class="nav-wishlist-icon">' + heartSvg + '</span>');
      }

      if (!link.querySelector('[data-wishlist-count]')) {
        link.insertAdjacentHTML('beforeend', '<span class="wishlist-badge" data-wishlist-count style="display:none">0</span>');
      }
    });
  })();
</script>
</body>
</html>
