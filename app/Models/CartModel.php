<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id',
        'product_id',
        'product_name',
        'price',
        'product_image',
        'quantity',
    ];
}
