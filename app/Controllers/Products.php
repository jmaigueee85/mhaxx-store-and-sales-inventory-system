<?php

namespace App\Controllers;

class Products extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Products Page',
            'products' => [
                ['id' => 1, 'name' => 'Wireless Mouse', 'price' => 450.00, 'stock' => 25],
                ['id' => 2, 'name' => 'USB-C Cable', 'price' => 150.00, 'stock' => 100],
                ['id' => 3, 'name' => 'Graphic T-Shirt', 'price' => 350.00, 'stock' => 50],
            ]
        ];
        return view('products/index', $data);
    }

    public function create()
    {
        echo '<h1>Add Product Form</h1><a href="/products">Back to Products</a>';
    }
}
