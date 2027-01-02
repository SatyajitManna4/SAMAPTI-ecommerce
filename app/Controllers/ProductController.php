<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;
use App\Models\WishlistModel;

class ProductController extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $cartModel     = new CartModel();
        $wishlistModel = new WishlistModel();
        $userId        = session()->get('user_id');

        $products = $productModel->findAll();

        if ($userId) {
            $cartItems     = $cartModel->where('user_id', $userId)->findAll();
            $cartCount     = array_sum(array_column($cartItems, 'quantity'));
            $wishlistItems = $wishlistModel->where('user_id', $userId)->findAll();

            $cartProductIds     = array_column($cartItems, 'product_id');
            $wishlistProductIds = array_column($wishlistItems, 'product_id');
        } else {
            $cartItems     = session()->get('cart') ?? [];
            $cartCount     = array_sum(array_column($cartItems, 'quantity'));
            $wishlistItems = session()->get('wishlist') ?? [];

            $cartProductIds     = array_keys($cartItems);
            $wishlistProductIds = array_keys($wishlistItems);
        }

        return view('homepage', [
            'products'           => $products,
            'cartCount'          => $cartCount,
            'wishlistCount'      => count($wishlistItems),
            'cartProductIds'     => $cartProductIds,
            'wishlistIds'        => $wishlistProductIds,
        ]);
    }

    public function addToWishlist()
    {
        $userId = session()->get('user_id');

        if (! $userId) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success'  => true,
                    'redirect' => base_url('login'),
                    ]);
                    }
                    return redirect()->to(base_url('login'))->with('error', 'Please log in to add items to your wishlist.');
    }

    $productModel = new ProductModel();
    $productId    = (int) $this->request->getPost('id');
    $product      = $productId > 0 ? $productModel->find($productId) : null;

    if (! $product) {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'That product is no longer available.',
            ]);
        }
        return redirect()->to(base_url('wishlist'))->with('error', 'That product is no longer available.');
    }

    $wishlistModel = new WishlistModel();
    $existing      = $wishlistModel->where('user_id', $userId)
        ->where('product_id', $productId)
        ->first();

    if (! $existing) {
        $saved = $wishlistModel->insert([
            'user_id'       => $userId,
            'product_id'    => $productId,
            'product_name'  => $product['product_name'],
            'product_image' => $product['product_image'],
            'price'         => $product['price'],
        ]);

        if (! $saved) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'Unable to add this product to your wishlist.',
                ]);
            }
            return redirect()->to(base_url('homepage'))->with('error', 'Unable to add this product to your wishlist.');
        }
    }

    $message = $existing ? 'Product is already in your wishlist.' : 'Product added to your wishlist.';

    if ($this->request->isAJAX()) {
        $wishlistCount = $wishlistModel->where('user_id', $userId)->countAllResults();

        return $this->response->setJSON([
            'success'       => true,
            'isWishlisted'  => true,
            'message'       => $message,
            'wishlistCount' => $wishlistCount,
        ]);
    }

    return redirect()->to(base_url('homepage'))->with('success', $message);
}


    public function viewWishlist()
    {
        $userId = session()->get('user_id');

        if ($userId) {
            $wishlistModel = new WishlistModel();
            $wishlist      = $wishlistModel->where('user_id', $userId)->findAll();
        } else {
            $wishlist = session()->get('wishlist') ?? [];
        }

        return view('wishlist', [
            'wishlist' => $wishlist,
            'totalQty' => count($wishlist),
        ]);
    }

    public function removeWishlist()
    {
        $userId = session()->get('user_id');
        $rowId = (int) $this->request->getPost('id');

        if ($rowId <= 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'The selected wishlist item could not be removed.',
                ]);
            }
            return redirect()->to(base_url('wishlist'))->with('error', 'The selected wishlist item could not be removed.');
        }

        if ($userId) {
            $wishlistModel = new WishlistModel();
            $existing = $wishlistModel->where('user_id', $userId)
                ->where('product_id', $rowId)
                ->first();
            $removed = $existing
                ? $wishlistModel->where('user_id', $userId)->where('product_id', $rowId)->delete()
                : false;
        } else {
            $wishlist = session()->get('wishlist') ?? [];
            $removed = isset($wishlist[$rowId]);
            unset($wishlist[$rowId]);
            session()->set('wishlist', $wishlist);
        }

        if (! $removed) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'The selected wishlist item could not be removed.',
                ]);
            }
            return redirect()->to(base_url('wishlist'))->with('error', 'The selected wishlist item could not be removed.');
        }

        if ($this->request->isAJAX()) {
            $wishlistCount = $userId
                ? (new WishlistModel())->where('user_id', $userId)->countAllResults()
                : count(session()->get('wishlist') ?? []);

            return $this->response->setJSON([
                'success' => true,
                'isWishlisted'  => false,
                'message' => 'Product removed from your wishlist.',
                'wishlistCount' => $wishlistCount,
            ]);
        }

        return redirect()->to(base_url('wishlist'))->with('success', 'Product removed from your wishlist.');
    }


    public function addToCart()
    {
        $userId       = session()->get('user_id');
        $productModel = new ProductModel();
        $productId    = (int) $this->request->getPost('id');

        $product = $productId > 0 ? $productModel->find($productId) : null;

        if (! $product) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'That product is no longer available.',
                ]);
            }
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

            $wishlist = session()->get('wishlist') ?? [];
            $removedFromWishlist = isset($wishlist[$productId]);
            if ($removedFromWishlist) {
                unset($wishlist[$productId]);
                session()->set('wishlist', $wishlist);
            }

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success'       => true,
                    'message'       => 'Product added to your cart.',
                    'cartCount'     => array_sum(array_column($cart, 'quantity')),
                    'wishlistCount' => count($wishlist),
                    'productId'     => $productId,
                    'removedFromWishlist' => $removedFromWishlist,
                ]);
            }

            return redirect()->to(base_url('homepage'));
        }

        $cartModel     = new CartModel();
        $wishlistModel = new WishlistModel();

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
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'Unable to add this product to your cart.',
                ]);
            }
            return redirect()->to(base_url('homepage'))->with('error', 'Unable to add this product to your cart.');
        }


        $removedFromWishlist = $wishlistModel->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();

        if ($this->request->isAJAX()) {
            $cartItems     = $cartModel->where('user_id', $userId)->findAll();
            $cartCount     = array_sum(array_column($cartItems, 'quantity'));
            $wishlistCount = $wishlistModel->where('user_id', $userId)->countAllResults();

            return $this->response->setJSON([
                'success'       => true,
                'message'       => 'Product added to your cart.',
                'cartCount'     => $cartCount,
                'wishlistCount' => $wishlistCount,
                'productId'     => $productId,
                'removedFromWishlist' => $removedFromWishlist,
            ]);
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
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Invalid cart quantity action.',
                ]);
            }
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

            if ($this->request->isAJAX()) {
                $cartCount = array_sum(array_column($cart, 'quantity'));
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Cart updated.',
                    'cartCount' => $cartCount,
                ]);
            }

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
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'Unable to update the cart item.',
                ]);
            }
            return redirect()->to(base_url('cart'))->with('error', 'Unable to update the cart item.');
        }

        if ($this->request->isAJAX()) {
            $cartItems = $cartModel->where('user_id', $userId)->findAll();
            $cartCount = array_sum(array_column($cartItems, 'quantity'));
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Cart updated.',
                'cartCount' => $cartCount,
            ]);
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

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Product removed from your cart.',
                    'cartCount' => array_sum(array_column($cart, 'quantity')),
                ]);
            }

            return redirect()->to(base_url('cart'));
        }

        $cartModel = new CartModel();

        if ($rowId <= 0 || ! $cartModel->where('user_id', $userId)->where('id', $rowId)->delete()) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'The selected cart item could not be removed.',
                ]);
            }
            return redirect()->to(base_url('cart'))->with('error', 'The selected cart item could not be removed.');
        }

        if ($this->request->isAJAX()) {
            $cartItems = $cartModel->where('user_id', $userId)->findAll();
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Product removed from your cart.',
                'cartCount' => array_sum(array_column($cartItems, 'quantity')),
            ]);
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

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order placed successfully!',
                'cartCount' => 0,
                'redirect' => base_url('cart'),
            ]);
        }

        return redirect()->to(base_url('cart'))->with('orderSuccess', 'Order placed successfully!');
    }
}                 