<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreModel extends Model
{
    protected $table            = 'stores';
    protected $protectFields    = false;
    protected $allowedFields    = [];
}
