<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreatePosts extends Seeder
{
    public function run()
    {
        // create a simple post
        $raw = [
            [
                'title' => 'Hello World',
                'slug' => 'hello-world',
                'content' => 'This is a simple post',
                'image' => 'hello-world.jpg',
                'status' => 1,
            ],
            [
                'title' => 'Hello World 2',
                'slug' => 'hello-world-2',
                'content' => 'This is a simple post 2',
                'image' => 'hello-world-2.jpg',
                'status' => 1,
            ],
        ];

        // Using Query Builder
        if (is_array($raw)) {
            $this->db->table('posts')->insertBatch($raw);
        } else {
            $this->db->table('posts')->insert($raw);
        }
    }
}
