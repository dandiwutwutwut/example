<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'product_reviews';
    protected $allowedFields    = ['product_id', 'link', 'rating', 'review_text', 'username', 'status'];

    public function getReviewsWithProduct($product_id)
    {
        if ($product_id) {
            return $this->select('product_reviews.*, products.name as product_name, products.slug as product_slug, products.image as product_image, products.image_color as product_image_color')
                ->where('product_reviews.status', 'approved')
                ->where('product_reviews.product_id', $product_id)
                ->join('products', 'products.id = product_reviews.product_id')
                ->findAll();
        }

        return $this->select('product_reviews.*, products.name as product_name, products.slug as product_slug, products.image as product_image, products.image_color as product_image_color')
            ->where('product_reviews.status', 'approved')
            ->join('products', 'products.id = product_reviews.product_id')
            ->findAll();
    }

    public function getAverageRating($product_id)
    {
        return number_format($this->select('AVG(rating) as rating')
            ->where('product_id', $product_id)
            ->where('status', 'approved')
            ->first()['rating'], 1);
    }

    public function getCountRating($product_id, $rating)
    {
        return $this->select('COUNT(rating) as count')
            ->where('product_id', $product_id)
            ->where('rating', $rating)
            ->where('status', 'approved')
            ->first()['count'];
    }

    public function getLiveReviews($limit = 5)
    {
        return $this->select('product_reviews.username, products.name as product_name, products.image as product_image')
            ->join('products', 'products.id = product_reviews.product_id', 'left')
            ->where('product_reviews.status', 'approved')
            ->where('product_reviews.username IS NOT NULL')
            ->where("product_reviews.username != ''")
            ->orderBy('product_reviews.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}
