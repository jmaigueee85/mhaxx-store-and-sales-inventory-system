<?php

namespace App\Controllers;

class Sales extends BaseController
{
    protected $saleModel;
    protected $productModel;
    protected $saleItemModel;

    public function __construct()
    {
        $this->saleModel = new \App\Models\SaleModel();
        $this->productModel = new \App\Models\ProductModel();
        $this->saleItemModel = new \App\Models\SaleItemModel();
    }

    public function index()
    {
        $data['sales'] = $this->saleModel->orderBy('created_at', 'DESC')->findAll();
        return view('sales/index', $data);
    }

    public function create()
    {
        $data['products'] = $this->productModel->findAll();
        return view('sales/create', $data);
    }

    public function store()
    {
        $productIds = $this->request->getPost('product_id');
        $quantities = $this->request->getPost('quantity');
        $totalAmount = 0;

        $saleData = [
            'total_amount' => 0,
            'customer_name' => $this->request->getPost('customer_name')
        ];
        $this->saleModel->save($saleData);
        $saleId = $this->saleModel->insertID();

        foreach ($productIds as $index => $productId) {
            $product = $this->productModel->find($productId);
            $quantity = $quantities[$index];
            $subtotal = $product['price'] * $quantity;
            $totalAmount += $subtotal;

            $saleItemData = [
                'sale_id' => $saleId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product['price'],
                'subtotal' => $subtotal
            ];
            $this->saleItemModel->save($saleItemData);

            $this->productModel->update($productId, [
                'quantity' => $product['quantity'] - $quantity
            ]);
        }

        $this->saleModel->update($saleId, ['total_amount' => $totalAmount]);
        return redirect()->to('/sales')->with('success', 'Sale completed successfully');
    }

    public function show($id)
    {
        $data['sale'] = $this->saleModel->find($id);
        $data['items'] = $this->saleItemModel->select('sale_items.*, products.name as product_name')
            ->join('products', 'products.id = sale_items.product_id')
            ->where('sale_id', $id)
            ->findAll();
        return view('sales/show', $data);
    }
}
