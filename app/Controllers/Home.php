<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();

        // Load the view with the products data
        return view('home', $data);
    }
}
