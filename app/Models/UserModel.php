<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $allowedFields    = [
        'user_name',
        'user_email',
        'phone_no',
        'password',
    ];

    // Validation
    protected $validationRules = [
        'id'         => 'permit_empty|is_natural_no_zero',
        'user_name'  => 'required|alpha_space|min_length[2]|max_length[100]',
        'user_email' => 'required|valid_email|max_length[150]|is_unique[users.user_email,id,{id}]',
        'phone_no'   => 'required|exact_length[10]|numeric',
        'password'   => 'required|string|max_length[255]',
    ];

    protected $validationMessages = [
        'user_email' => [
            'is_unique' => 'The email address is already in use.',
        ],
    ];
}
