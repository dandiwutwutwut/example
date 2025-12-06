<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantModel extends Model
{
    protected $table            = 'product_variants';
    protected $allowedFields    = ['product_id', 'slug', 'name', 'info', 'price', 'status', 'description'];

    public function getVariant($where = null, $select = "*")
    {
        if ($where == null) {
            return $this->findAll();
        }
        return $this->select($select)->where($where)->first();
    }

    public function getVariants($where = null)
    {
        if ($where == null) {
            return $this->findAll();
        }
        return $this->where($where)->findAll();
    }
}
