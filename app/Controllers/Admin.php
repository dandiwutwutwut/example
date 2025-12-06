<?php

namespace App\Controllers;

use Hermawan\DataTables\DataTable;
use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $pModel;

    public function __construct()
    {
        $this->pModel = new \App\Models\ProductModel();
    }

    public function index()
    {
        // Menggunakan query builder dengan JOIN untuk mendapatkan total dalam satu query
        $result = $this->pModel->db->table('products p')
            ->select('COUNT(DISTINCT p.id) as total_product, COUNT(v.id) as total_variant')
            ->join('product_variants v', 'v.product_id = p.id', 'left')
            ->get()
            ->getRow();

        $data = [
            'title' => 'Admin',
            'total_product' => $result->total_product,
            'total_variant' => $result->total_variant
        ];

        return view('Admin/index', $data);
    }
}
