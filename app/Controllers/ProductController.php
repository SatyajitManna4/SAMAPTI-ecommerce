<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;

class ProductController extends BaseController
{
    // 1. Load Homepage with Products & Cart Count from DB
    public function index()
    {
        $productModel = new ProductModel();
        $cartModel    = new CartModel();
        $userId       = session()->get('user_id');

        $products = $productModel->findAll();

        // Get cart count for logged-in user (0 if guest)
        $cartItems = $userId ? $cartModel->where('user_id', $userId)->findAll() : [];
        $cartCount = array_sum(array_column($cartItems, 'quantity'));

        return view('homepage', [
            'products'  => $products,
            'cartCount' => $cartCount,
        ]);
    }

    // 2. Add Product to DB Cart
    public function addToCart()
    {
        $userId = session()->get('user_id');

        // Redirect to login if user is not signed in (required by carts_user_id_foreign)
        if (! $userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to add items to your cart.');
        }

        $productModel = new ProductModel();
        $cartModel    = new CartModel();
        $productId    = (int) $this->request->getPost('id');

        $product = $productId > 0 ? $productModel->find($productId) : null;

        if (! $product) {
            return redirect()->to(base_url('cart'))->with('error', 'That product is no longer available.');
        }

        // Check if item already exists in cart for this user
        $existing = $cartModel->where('user_id', $userId)
                              ->where('product_id', $productId)
                              ->first();

        if ($existing) {
            $saved = $cartModel->where('user_id', $userId)->update($existing['id'], [
                'quantity' => $existing['quantity'] + 1,
            ]);
        } else {
            $saved = $cartModel->insert([
                'user_id'       => $userId,
                'product_id'    => $productId,
                'product_name'  => $product['product_name'],
                'price'         => $product['price'],
                'product_image' => $product['product_image'],
                'quantity'      => 1,
            ]);
        }

        if (! $saved) {
            return redirect()->to(base_url('cart'))->with('error', 'Unable to add this product to your cart.');
        }

        return redirect()->to(base_url('cart'));
    }

    // 3. View Cart Page from DB
    public function viewCart()
    {
        $userId = session()->get('user_id');

        if (! $userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to view your cart.');
        }

        $cartModel = new CartModel();
        $cart      = $cartModel->where('user_id', $userId)->findAll();

        $totalQty   = 0;
        $totalPrice = 0;

        foreach ($cart as $item) {
            $totalQty   += $item['quantity'];
            $totalPrice += $item['price'] * $item['quantity'];
        }

        return view('cart', [
            'cart'       => $cart,
            'totalQty'   => $totalQty,
            'totalMrp'   => $totalPrice,
            'totalPrice' => $totalPrice,
        ]);
    }

    // 4. Increase or Decrease Cart Item Quantity in DB
    public function updateCart()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to update your cart.');
        }

        $cartModel = new CartModel();
        $rowId     = (int) $this->request->getPost('id');
        $action    = $this->request->getPost('action');

        if (! in_array($action, ['increase', 'decrease'], true)) {
            return redirect()->to(base_url('cart'))->with('error', 'Invalid cart quantity action.');
        }

        $item = $rowId > 0
            ? $cartModel->where('user_id', $userId)->where('id', $rowId)->first()
            : null;

        if (! $item) {
            return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be found.');
        }

        if ($action === 'increase') {
            $saved = $cartModel->where('user_id', $userId)->update($rowId, [
                'quantity' => $item['quantity'] + 1,
            ]);
        } elseif ($item['quantity'] <= 1) {
            $saved = $cartModel->where('user_id', $userId)->delete($rowId);
        } else {
            $saved = $cartModel->where('user_id', $userId)->update($rowId, [
                'quantity' => $item['quantity'] - 1,
            ]);
        }

        if (! $saved) {
            return redirect()->to(base_url('cart'))->with('error', 'Unable to update the cart item.');
        }

        return redirect()->to(base_url('cart'));
    }

    // 5. Remove Item from DB Cart
    public function removeCart()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to update your cart.');
        }

        $cartModel = new CartModel();
        $rowId     = (int) $this->request->getPost('id');

        if ($rowId <= 0 || ! $cartModel->where('user_id', $userId)->where('id', $rowId)->delete()) {
            return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be removed.');
        }

        return redirect()->to(base_url('cart'));
    }

    // 6. Place Order & Clear DB Cart
    public function placeOrder()
    {
        $userId    = session()->get('user_id');

        if (! $userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to place your order.');
        }

        $cartModel = new CartModel();
        $cartModel->where('user_id', $userId)->delete();

        return redirect()->to(base_url('cart'))->with('orderSuccess', 'Order placed successfully!');
    }
}
