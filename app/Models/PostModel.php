<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'posts';
    protected $protectFields    = false;

    // Dates
    protected $useTimestamps = true;

    public function getPosts()
    {
        return $this->where('status', 1)->orderBy('created_at', 'desc')->findAll();
    }
}
