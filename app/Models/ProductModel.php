<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'product_name',
        'product_image',
        'product_description',
        'price',
        'quantity',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id'                   => 'permit_empty|is_natural_no_zero',
        'product_name'         => 'required|string|min_length[2]|max_length[100]',
        'product_image'        => '',
        'product_description'  => 'required|string|max_length[100]',
        'price'                => 'required|numeric|greater_than_equal_to[0]',
        'quantity'             => '',

    ];

    
}
