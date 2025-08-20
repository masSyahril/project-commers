<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();

        return view('products/index', $data);
    }

    public function show($id)
    {
        $productModel = new ProductModel();
         $product = $productModel->find($id);
        $data['product'] = $productModel->find($id);

        if (!$data['product']) {
            return redirect()->to('/products')->with('error', 'Product not found');
        }

        $relatedProducts = $productModel->where('id !=', $id)->orderBy('created_at', 'DESC')->findAll(4);

    $data = [
        'product' => $product,
        'relatedProducts' => $relatedProducts,
    ];

    // return view('products/show', $data);
        return view('products/show', $data);
    }

    public function create()
    {
        return view('products/create');
    }

    public function store()
    {
                $productModel = new ProductModel();

        $img = $this->request->getFile('image_file');
        $fileName = null;

        if ($img && $img->isValid() && !$img->hasMoved()) {
            $uploadPath = ROOTPATH . 'public/uploads/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Use original filename and sanitize spaces
            $fileName = preg_replace('/\s+/', '_', $img->getName());

            if (!$img->move($uploadPath, $fileName)) {
                return redirect()->back()->with('error', 'Failed to upload image.');
            }
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'image'       => $fileName,
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        $productModel->insert($data);

        return redirect()->to('/products')->with('success', 'Product added successfully!');
    }

    public function delete($id)
{
    $productModel = new ProductModel();
    $product = $productModel->find($id);

    if (!$product) {
        return redirect()->to('/products')->with('error', 'Product not found.');
    }

    // Delete image file if exists
    if ($product['image']) {
        $imagePath = ROOTPATH . 'public/uploads/' . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath); // delete the file
        }
    }

    // Delete product from database
    $productModel->delete($id);

    return redirect()->to('/products')->with('success', 'Product deleted successfully.');
}


public function edit($id)
{
    $productModel = new ProductModel();
    $data['product'] = $productModel->find($id);

    if (!$data['product']) {
        return redirect()->to('/products')->with('error', 'Product not found.');
    }

    return view('products/edit', $data);
}

public function update($id)
{
    $productModel = new ProductModel();
    $product = $productModel->find($id);

    if (!$product) {
        return redirect()->to('/products')->with('error', 'Product not found.');
    }

    $img = $this->request->getFile('image_file');
    $fileName = $product['image']; // keep existing image by default

    if ($img && $img->isValid() && !$img->hasMoved()) {
        $uploadPath = ROOTPATH . 'public/uploads/';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

        // Delete old image if exists
        if ($product['image']) {
            $oldPath = $uploadPath . $product['image'];
            if (file_exists($oldPath)) unlink($oldPath);
        }

        // Save new image
        $fileName = preg_replace('/\s+/', '_', $img->getName());
        $img->move($uploadPath, $fileName);
    }

    $data = [
        'name'        => $this->request->getPost('name'),
        'description' => $this->request->getPost('description'),
        'price'       => $this->request->getPost('price'),
        'image'       => $fileName,
    ];

    $productModel->update($id, $data);

    return redirect()->to('/products')->with('success', 'Product updated successfully!');
}



    // public function store()
    // {
    //     $productModel = new ProductModel();
    //     // $data = $this->request->getPost();

    //     $img = $this->request->getFile('image_file');
    //     if ($img && $img->isValid() && !$img->hasMoved()){
    //         $newName = $img->getName();
    //         $newName = preg_replace('/\s+/', '_', $newName); // replace spaces with underscores
    //         $img->move(ROOTPATH . 'public/assets/uploads', $newName);
    //     } else {
    //         return redirect()->back()->withInput()->with('error', 'Image upload failed');
    //     }

    //     $data = [
    //         'name' => $this->request->getVar('name'),
    //         'description' => $this->request->getVar('description'),
    //         'price' => $this->request->getVar('price'),
    //         'image' =>$newName,
    //         'creted_at' => date('Y-m-d H:i:s'),

    //     ];

    //     $productModel->insert($data);
    //     return redirect()->to('/products')->with('success', 'Product created successfully');
    // }
}
  