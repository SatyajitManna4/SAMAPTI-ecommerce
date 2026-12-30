<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;

class ProductController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $cartModel    = new CartModel();
        $userId       = session()->get('user_id');

        $products = $productModel->findAll();

        if ($userId) {
            $cartItems = $cartModel->where('user_id', $userId)->findAll();
            $cartCount = array_sum(array_column($cartItems, 'quantity'));
        } else {
            $cartItems = session()->get('cart') ?? [];
            $cartCount = array_sum(array_column($cartItems, 'quantity'));
        }

        return view('homepage', [
            'products'  => $products,
            'cartCount' => $cartCount,
        ]);
    }

    public function addToCart()
    {
        $userId = session()->get('user_id');

        $productModel = new ProductModel();
        $productId    = (int) $this->request->getPost('id');

        $product = $productId > 0 ? $productModel->find($productId) : null;

        if (! $product) {
            return redirect()->to(base_url('cart'))->with('error', 'That product is no longer available.');
        }

        if (! $userId) {
            $cart = session()->get('cart') ?? [];

            if (isset($cart[$productId])) {
                $cart[$productId]['quantity']++;
            } else {
                $cart[$productId] = [
                    'name'     => $product['product_name'],
                    'price'    => $product['price'],
                    'image'    => $product['product_image'],
                    'quantity' => 1,
                ];
            }

            session()->set('cart', $cart);

            return redirect()->to(base_url('homepage'));
        }

        $cartModel = new CartModel();

        $existing = $cartModel->where('user_id', $userId) //already in cart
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
            return redirect()->to(base_url('homepage'))->with('error', 'Unable to add this product to your cart.');
        }

        return redirect()->to(base_url('homepage'));
    }

    public function viewCart()
    {
        $userId = session()->get('user_id');

        if ($userId) {
            $cartModel = new CartModel();
            $cart      = $cartModel->where('user_id', $userId)->findAll();
        } else {
            $cart = session()->get('cart') ?? [];
        }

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

    public function updateCart()
    {
        $userId = session()->get('user_id');
        $rowId  = (int) $this->request->getPost('id');
        $action = $this->request->getPost('action');

        if (! in_array($action, ['increase', 'decrease'], true)) {
            return redirect()->to(base_url('cart'))->with('error', 'Invalid cart quantity action.');
        }

        if (! $userId) {
            $cart = session()->get('cart') ?? [];

            if (! isset($cart[$rowId])) {
                return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be found.');
            }

            if ($action === 'increase') {
                $cart[$rowId]['quantity']++;
            } elseif ($cart[$rowId]['quantity'] <= 1) {
                unset($cart[$rowId]);
            } else {
                $cart[$rowId]['quantity']--;
            }

            session()->set('cart', $cart);

            return redirect()->to(base_url('cart'));
        }

        $cartModel = new CartModel();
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

    public function removeCart()
    {
        $userId = session()->get('user_id');
        $rowId = (int) $this->request->getPost('id');

        if (! $userId) {
            $cart = session()->get('cart') ?? [];

            if ($rowId <= 0 || ! isset($cart[$rowId])) {
                return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be removed.');
            }

            unset($cart[$rowId]);
            session()->set('cart', $cart);

            return redirect()->to(base_url('cart'));
        }

        $cartModel = new CartModel();

        if ($rowId <= 0 || ! $cartModel->where('user_id', $userId)->where('id', $rowId)->delete()) {
            return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be removed.');
        }

        return redirect()->to(base_url('cart'));
    }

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
