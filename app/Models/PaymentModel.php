<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payment_method';
    protected $protectFields    = false;
    protected $allowedFields    = [];
}
