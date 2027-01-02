<?php

namespace App\Controllers;

use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function index()
    {
        if (session()->has('user_id')) {
            $wishlistModel = new WishlistModel();
            $dbItems = $wishlistModel->where('user_id', session()->get('user_id'))->findAll();

            $cart = [];
            foreach ($dbItems as $row) {
                $cart[$row['product_id']] = [
                    'name'  => $row['name'],
                    'price' => (int) $row['price'],
                    'image' => $row['image'],
                ];
            }
        } else {
            $cart = session()->get('wishlist') ?? [];
        }

    }

    public function add()
    {
        $id    = $this->request->getPost('id');
        $name  = $this->request->getPost('name');
        $price = (int) $this->request->getPost('price');
        $image = $this->request->getPost('image');

        if (session()->has('user_id')) {
            $wishlistModel = new WishlistModel();
            $userId    = session()->get('user_id');

            $existing = $wishlistModel->where(['user_id' => $userId, 'product_id' => $id])->first();

            if ($existing) {
                $wishlistModel->update($existing['id'], ['quantity' => $existing['quantity'] + 1]);
            } else {
                $wishlistModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $id,
                    'name'       => $name,
                    'price'      => $price,
                    'image'      => $image,
                    'quantity'   => 1,
                ]);
            }
        } else {
            $session = session();
            $cart = $session->get('cart') ?? [];

            if (isset($cart[$id])) {
                $cart[$id]['quantity'] += 1;
            } else {
                $cart[$id] = [
                    'name'      => $name,
                    'price'     => $price,
                    'image'     => $image,
                    'quantity'  => 1,
                ];
            }

            $session->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

    public function remove()
    {
        $id = $this->request->getPost('id');

        if (session()->has('user_id')) {
            $wishlistModel = new WishlistModel();
            $wishlistModel->where(['user_id' => session()->get('user_id'), 'product_id' => $id])->delete();
        } else {
            $session = session();
            $cart = $session->get('cart') ?? [];
            unset($cart[$id]);
            $session->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

}

