<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreateAdmin extends Seeder
{
    public function run()
    {
        $data = [
            'name' => 'Admin',
            'username' => 'nata',
            'email' => 'siapa@skiff.com',
            'role' => 'admin',
            'is_active' => 1,
            'password' => password_hash('siapakira', PASSWORD_DEFAULT),
        ];

        // Using Query Builder
        $this->db->table('users')->insert($data);
    }
}
