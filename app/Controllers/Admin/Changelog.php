<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Changelog extends BaseController
{
    public function index()
    {
        // DB Pusher
        update_database();

        $data = [
            'title' => 'Changelog',
            'page_title' => 'Changelog',
        ];
        return view('Admin/changelog', $data);
    }
}
