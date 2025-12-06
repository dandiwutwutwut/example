<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index($page = 'home')
    {
        $param_id = $this->request->getGet('id');
        $product_name = '';
        $product_description = '';
        $og_image = '';

        if ($param_id) {
            // Hanya query ke database jika ada parameter id
            $productModel = new \App\Models\ProductModel();
            $product = $productModel->where('slug', $param_id)->first();

            if ($product) {
                $product_name = $product['name'];
                $product_description = "Ayo beli $product_name dengan harga terbaik!";
                $og_image = 'assets/images/og/product/' . $product['og_image'];
            }
        }

        // Gunakan nilai default jika tidak ada product
        if (!$product_name) {
            $product_description = clean_tag(getStore('description_home'));
            $og_image = 'assets/images/og/' . getStore('og_main');
        }

        // Fallback untuk og_image jika file tidak ada
        if (!$og_image || !file_exists($og_image)) {
            $og_image = 'assets/images/og/og_image.jpg';
        }

        // passing data to view
        $data = [
            'title' => $product_name ?: (getStore('title') ?: 'Toko Digital'),
            'meta_description' => $product_description,
            'og_url' => base_url($og_image),
            'content' => $page
        ];

        return view('Layouts/Starter', $data);
    }
}
