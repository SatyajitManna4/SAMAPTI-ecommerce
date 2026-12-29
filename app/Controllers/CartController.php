<?php

namespace App\Controllers;

use App\Models\CartModel;

class CartController extends BaseController
{
    public function index()
    {
        if (session()->has('user_id')) {
            $cartModel = new CartModel();
            $dbItems = $cartModel->where('user_id', session()->get('user_id'))->findAll();

            // Format DB rows to match your session array structure
            $cart = [];
            foreach ($dbItems as $row) {
                $cart[$row['product_id']] = [
                    'name'  => $row['name'],
                    'price' => (int) $row['price'],
                    'image' => $row['image'],
                    'quantity'   => (int) $row['quantity'],
                ];
            }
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
            'cart'          => $cart,
            'totalQty'      => $totalQty,
            'totalPrice'    => $totalPrice,
            
        ]);
    }

    public function add()
    {
        $id    = $this->request->getPost('id');
        $name  = $this->request->getPost('name');
        $price = (int) $this->request->getPost('price');
        $image = $this->request->getPost('image');

        if (session()->has('user_id')) {
            $cartModel = new CartModel();
            $userId    = session()->get('user_id');

            $existing = $cartModel->where(['user_id' => $userId, 'product_id' => $id])->first();

            if ($existing) {
                $cartModel->update($existing['id'], ['quantity' => $existing['quantity'] + 1]);
            } else {
                $cartModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $id,
                    'name'       => $name,
                    'price'      => $price,
                    'image'      => $image,
                    'quantity'        => 1,
                ]);
            }
        } else {
            $session = session();
            $cart = $session->get('cart') ?? [];

            if (isset($cart[$id])) {
                $cart[$id]['quantity'] += 1;
            } else {
                $cart[$id] = [
                    'name'  => $name,
                    'price' => $price,
                    'image' => $image,
                    'quantity'   => 1,
                ];
            }

            $session->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

    public function update()
    {
        $id     = $this->request->getPost('id');
        $action = $this->request->getPost('action');

        if (session()->has('user_id')) {
            $cartModel = new CartModel();
            $userId    = session()->get('user_id');
            $existing  = $cartModel->where(['user_id' => $userId, 'product_id' => $id])->first();

            if ($existing) {
                if ($action === 'increase') {
                    $cartModel->update($existing['id'], ['quantity' => $existing['quantity'] + 1]);
                } elseif ($action === 'decrease') {
                    $newQty = $existing['quantity'] - 1;
                    if ($newQty <= 0) {
                        $cartModel->delete($existing['id']);
                    } else {
                        $cartModel->update($existing['id'], ['quantity' => $newQty]);
                    }
                }
            }
        } else {
            $session = session();
            $cart = $session->get('cart') ?? [];

            if (isset($cart[$id])) {
                if ($action === 'increase') {
                    $cart[$id]['quantity'] += 1;
                } elseif ($action === 'decrease') {
                    $cart[$id]['quantity'] -= 1;
                    if ($cart[$id]['quantity'] <= 0) {
                        unset($cart[$id]);
                    }
                }
            }

            $session->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

    public function remove()
    {
        $id = $this->request->getPost('id');

        if (session()->has('user_id')) {
            $cartModel = new CartModel();
            $cartModel->where(['user_id' => session()->get('user_id'), 'product_id' => $id])->delete();
        } else {
            $session = session();
            $cart = $session->get('cart') ?? [];
            unset($cart[$id]);
            $session->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

    public function order()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(base_url('login'))->with('error', 'Please login to place your order.');
        }

        $cartModel = new CartModel();
        $cartModel->where('user_id', session()->get('user_id'))->delete();
        session()->remove('cart');

        return redirect()->to(base_url('cart'))->with('orderSuccess', 'Order placed successfully! Thank you for shopping with us.');
    }
}
