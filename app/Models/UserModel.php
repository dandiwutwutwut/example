<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'username', 'email', 'role', 'is_active', 'password'];

    public function get_user($where = null, $select = '*')
    {
        $this->select($select);
        if ($where) $this->where($where);
        return $this->get()->getRowArray();
    }
}
