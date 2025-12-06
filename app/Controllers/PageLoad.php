<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\ReviewModel;
use App\Models\ProductModel;

class PageLoad extends BaseController
{
    public function index()
    {
        $paymentModel = new \App\Models\PaymentModel();
        $data = [
            'title' => 'Home',
            'payment' => $paymentModel->orderBy('sort_id', 'ASC')->findAll()
        ];

        return view('PageLoad/index', $data);
    }

    public function contact()
    {
        return view('PageLoad/contact');
    }

    public function asap()
    {
        return view('PageLoad/asap');
    }

    public function footer()
    {
        return view('PageLoad/footer_full');
    }

    public function review($link)
    {
        $reviewModel = new ReviewModel();
        $productModel = new ProductModel();
        $review = $reviewModel->where('link', $link)->first();

        if ($this->request->getPost()) {
            $form = [
                'rating' => $this->request->getPost('rating') ?: 5,
                'review_text' => $this->request->getPost('review_text'),
                'status' => 'approved',
                'username' => $this->request->getPost('hide_name') ? null : $this->request->getPost('username')
            ];

            $reviewModel->update($review['id'], $form);
            return redirect()->to('review/' . $link);
        }

        $data = [
            'title' => 'Ulasan',
            'review' => $review,
            'product' => $productModel->where('id', $review['product_id'])->first()
        ];

        return view('PageLoad/review', $data);
    }

    public function reviews()
    {
        $params = $this->request->getGet('product_id');

        $reviewModel = new ReviewModel();
        $productModel = new ProductModel();

        $data = [
            'title' => 'Ulasan',
            'reviews' => $reviewModel->getReviewsWithProduct($params),
            'products' => $productModel->findAll(),
            'params' => $params
        ];

        return view('PageLoad/reviews', $data);
    }
}
