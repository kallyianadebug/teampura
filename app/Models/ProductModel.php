<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'product_code', 'name', 'category_id', 'price', 
        'quantity', 'min_stock', 'unit', 'description'
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
}