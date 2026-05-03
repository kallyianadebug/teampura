<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'invoice_no', 'user_id', 'customer_name', 'total_amount',
        'grand_total', 'amount_paid', 'change_amount',
        'payment_method', 'status', 'sale_date'
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
}