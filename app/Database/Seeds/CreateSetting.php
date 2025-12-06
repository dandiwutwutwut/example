<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreateSetting extends Seeder
{
    public function run()
    {
        helper('nata_helper');
        $data = [
            'name' => 'Tokonata',
            'title' => 'Toko Digital',
            'btn_order_type' => 'area',
            'license_key' => nata_random_string(32),
        ];

        // Using Query Builder
        $this->db->table('stores')->insert($data);
    }
}
