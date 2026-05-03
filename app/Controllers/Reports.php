<?php

namespace App\Controllers;

class Reports extends BaseController
{
    public function index()
    {
        $data['title'] = 'Reports - MixMixStore';
        return view('reports/index', $data);
    }
    
    public function inventory()
    {
        $productModel = new \App\Models\ProductModel();
        $data['products'] = $productModel->findAll();
        $data['title'] = 'Inventory Report - MixMixStore';
        return view('reports/inventory', $data);
    }
    
    public function sales()
    {
        $saleModel = new \App\Models\SaleModel();
        $data['sales'] = $saleModel->findAll();
        $data['total_sales'] = $saleModel->selectSum('grand_total')->first()['grand_total'] ?? 0;
        $data['title'] = 'Sales Report - MixMixStore';
        return view('reports/sales', $data);
    }
}