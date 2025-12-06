<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Hermawan\DataTables\DataTable;

class Reviews extends BaseController
{
    protected $reviewModel;
    protected $productModel;

    public function __construct()
    {
        $this->reviewModel = new \App\Models\ReviewModel();
        $this->productModel = new \App\Models\ProductModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Reviews',
            'reviews' => $this->reviewModel->findAll(),
            'products' => $this->productModel->findAll(),
        ];
        return view('Admin/ulasan/index', $data);
    }

    public function postListApi()
    {
        $builder = $this->reviewModel->select('id, link, product_id, username, rating, review_text, status, created_at');

        return DataTable::of($builder)
            ->setSearchableColumns(['review_text', 'status', 'created_at', 'username'])
            ->format('product_id', function ($value) {
                $product = $this->productModel->find($value);
                return $product ? $product['name'] : '<span class="badge bg-danger">Product Deleted</span>';
            })
            ->edit('username', function ($row) {
                if ($row->username) {
                    return ucwords($row->username);
                }
                return 'Someone';
            })
            ->edit('rating', function ($row) {
                return str_repeat('★', $row->rating) . str_repeat('☆', 5 - $row->rating);
            })
            ->edit('review_text', function ($row) {
                if ($row->review_text) {
                    return strlen($row->review_text) > 30 ? substr($row->review_text, 0, 30) . '...' : $row->review_text;
                }
            })
            ->format('created_at', function ($value) {
                return date('d/m/Y - H:i:s', strtotime($value));
            })
            ->add('action', function ($data) {
                return '<button type="button" class="btn btn-sm btn-danger reviewDelete" data-id_review="' . $data->id . '">Delete</button>
                <button type="button" class="btn btn-sm btn-info copyLink" data-link="' . base_url('review/' . $data->link) . '">Copy</button>
                ';
            })
            ->edit('status', function ($row) {
                if ($row->status == 'approved') {
                    return '<span class="badge bg-success">Approved<span>';
                } elseif ($row->status == 'rejected') {
                    return '<span class="badge bg-danger">Rejected<span>';
                }
                return '<span class="badge bg-danger">Pending<span>';
            })
            ->toJson(true);
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $id_review = $this->request->getPost('id_review');
            $this->reviewModel->delete($id_review);
            return json_encode(['status' => 'success']);
        }
    }
    public function create()
    {
        $product_id = $this->request->getPost('product_id');
        $username = $this->request->getPost('username');
        $random = nata_random_string(8);

        // add response error when product_id and username is empty
        if (empty($product_id) || empty($username)) {
            return response()->setStatusCode(200)
                ->setJSON([
                    'status' => 'failed',
                    'message' => 'Product ID and Username cannot be empty'
                ]);
        }

        $saved = $this->reviewModel->save([
            'product_id' => $product_id,
            'username' => $username,
            'link' => $random
        ]);

        if ($saved) {
            return response()->setStatusCode(200)
                ->setJSON([
                    'status' => 'success',
                    'link' => base_url('review/' . $random)
                ]);
        } else {
            return response()->setStatusCode(400)
                ->setJSON([
                    'status' => 'failed'
                ]);
        }
    }

    public function live()
    {
        $reviews = $this->reviewModel->getLiveReviews(10);

        $dataList = [];
        foreach ($reviews as $review) {
            $product_image = $review['product_image'] ? base_url('assets/images/product/' . $review['product_image']) : (getStore('favicon') ? base_url('assets/images/favicon/' . getStore('favicon')) : base_url('assets/images/favicon.png'));
            $dataList[] = [
                'name'      => $review['username'],
                'product'   => $review['product_name'] ?? 'Produk Terbaik (Rahasia)',
                'imageUrl'  => $product_image
            ];
        }

        return $this->response->setJSON($dataList);
    }

    public function store()
    {
        // 
    }
}
