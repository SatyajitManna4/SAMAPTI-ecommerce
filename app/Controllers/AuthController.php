<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CartModel;
use App\Models\ProductModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('homepage');
    }

    public function loginview()
    {
    
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');

        return view('login');
    }

    public function login()
    {
        $userModel = new UserModel();
        $email     = $this->request->getPost('user_email');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('user_email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $sessionCart = session()->get('cart');
            $hasGuestCart = is_array($sessionCart) && ! empty($sessionCart);

            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['user_name'],
                'user_email' => $user['user_email'],
                'isLoggedIn' => true,
            ]);

            if ($hasGuestCart) {
                $cartModel = new CartModel();
                $productModel = new ProductModel();
                $db = db_connect();
                $db->transBegin();

                foreach ($sessionCart as $key => $item) {
                    $productId = (int) ($item['product_id'] ?? $key);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $product = $productId > 0 ? $productModel->find($productId) : null;

                    if (! $product || $quantity < 1) {
                        $db->transRollback();
                        return redirect()->to(base_url('cart'))->with('error', 'Unable to save your cart. One of its products is no longer available.');
                    }

                    $existing = $cartModel->where([
                        'user_id'    => $user['id'],
                        'product_id' => $productId,
                    ])->first();

                    if ($existing) {
                        $saved = $cartModel->update($existing['id'], [
                            'quantity' => $existing['quantity'] + $quantity,
                        ]);
                    } else {
                        $saved = $cartModel->insert([
                            'user_id'       => $user['id'],
                            'product_id'    => $productId,
                            'product_name'  => $product['product_name'],
                            'price'         => $product['price'],
                            'product_image' => $product['product_image'],
                            'quantity'      => $quantity,
                        ]);
                    }

                    if (! $saved) {
                        $db->transRollback();
                        return redirect()->to(base_url('cart'))->with('error', 'Unable to save your cart. Please try again.');
                    }
                }

                if (! $db->transStatus()) {
                    $db->transRollback();
                    if ($this->request->isAJAX()) {
                        return $this->response->setStatusCode(500)->setJSON([
                            'success' => false,
                            'message' => 'Unable to save your cart. Please try again.',
                        ]);
                    }
                    return redirect()->to(base_url('cart'))->with('error', 'Unable to save your cart. Please try again.');
                }

                $db->transCommit();
                session()->remove('cart');
            }

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Signed in successfully.',
                    'redirect' => $hasGuestCart ? base_url('cart') : base_url('homepage'),
                ]);
            }

            return redirect()->to($hasGuestCart ? base_url('cart') : base_url('homepage'));
        }

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Invalid email or password.',
            ]);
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
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Please correct the highlighted fields.',
                    'errors' => $this->validator->getErrors(),
                ]);
            }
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
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Account could not be created.',
                    'errors' => $userModel->errors(),
                ]);
            }
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Account created! Please sign in.',
                'redirect' => base_url('login'),
            ]);
        }

        return redirect()->to('/login')->with('success', 'Account created! Please sign in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/homepage')->with('success', 'Logged out successfully.');
    }
}
