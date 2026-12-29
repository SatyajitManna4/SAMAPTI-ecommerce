<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CartModel; // Make sure this matches your Cart Model name

class AuthController extends BaseController
{
    public function index()
    {
        return view('homepage');
    }

    public function loginview()
    {
        return view('login');
    }

    public function login()
    {
        $userModel = new UserModel();
        $email     = $this->request->getPost('user_email');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('user_email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['user_name'],
                'user_email' => $user['user_email'],
                'isLoggedIn' => true,
            ]);

            // Sync guest session cart into database upon login
            $sessionCart = session()->get('cart');

            if (!empty($sessionCart) && is_array($sessionCart)) {
                $cartModel = new CartModel();

                foreach ($sessionCart as $key => $item) {
                    $productId      = $item['product_id'] ?? $key;
                    $quantity       = $item['quantity'] ?? $item['quantity'] ?? 1;

                    // Check if user already has this product in the database
                    $existing = $cartModel->where([
                        'user_id'    => $user['id'],
                        'product_id' => $productId,
                    ])->first();

                    if ($existing) {
                        // Add guest quantity to existing DB quantity
                        $cartModel->update($existing['id'], [
                            'quantity' => $existing['quantity'] + $quantity,
                        ]);
                    } else {
                        // Insert new row into DB
                        $cartModel->insert([
                            'user_id'    => $user['id'],
                            'product_id' => $productId,
                            'quantity'   => $quantity,
                        ]);
                    }
                }

                // Clear temporary guest session cart so items aren't duplicated
                session()->remove('cart');
            }

            return redirect()->to('/homepage');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function registerView()
    {
        return view('register');
    }

    public function register()
    {
        $rules = [
            'user_name'  => 'required|alpha_space|min_length[2]|max_length[100]',
            'user_email' => 'required|valid_email|max_length[150]|is_unique[users.user_email]',
            'phone_no'   => 'required|exact_length[10]|numeric',
            'password'   => 'required|min_length[8]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $inserted = $userModel->insert([
            'user_name'  => $this->request->getPost('user_name'),
            'user_email' => $this->request->getPost('user_email'),
            'phone_no'   => $this->request->getPost('phone_no'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        if (! $inserted) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        return redirect()->to('/login')->with('success', 'Account created! Please sign in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
