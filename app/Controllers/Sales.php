<?php

namespace App\Controllers;

class Sales extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $sales = $db->query("SELECT * FROM sales ORDER BY id DESC")->getResultArray();
        
        $data['sales'] = $sales;
        $data['title'] = 'Sales - MixMixStore';
        return view('sales/index', $data);
    }
    
    public function pos()
    {
        $db = \Config\Database::connect();
        $products = $db->query("SELECT * FROM products WHERE quantity > 0 ORDER BY id")->getResultArray();
        
        $data['products'] = $products;
        $data['title'] = 'Point of Sale - MixMixStore';
        return view('sales/pos', $data);
    }
    
    public function store()
    {
        $db = \Config\Database::connect();
        
        $cartJson = $this->request->getPost('cart');
        $grand_total = floatval($this->request->getPost('grand_total'));
        $amount_paid = floatval($this->request->getPost('amount_paid'));
        $change_amount = floatval($this->request->getPost('change_amount'));
        $customer_name = $this->request->getPost('customer_name') ?: 'Walk-in Customer';
        $payment_method = $this->request->getPost('payment_method') ?: 'cash';
        
        $cart = json_decode($cartJson, true);
        
        if (empty($cart)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart is empty']);
        }
        
        $userId = session()->get('user_id');
        if (!$userId) {
            $userId = 1;
        }
        
        $invoiceNo = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $db->transStart();
        
        // Insert sale
        $saleSql = "INSERT INTO sales (invoice_no, user_id, customer_name, total_amount, grand_total, amount_paid, change_amount, payment_method, status, sale_date) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $db->query($saleSql, [
            $invoiceNo, $userId, $customer_name, $grand_total, 
            $grand_total, $amount_paid, $change_amount, $payment_method, 'completed'
        ]);
        
        $saleId = $db->insertID();
        
        if (!$saleId) {
            $db->transRollback();
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to save sale']);
        }
        
        $totalItems = 0;
        
        foreach ($cart as $item) {
            // Get current stock
            $stockResult = $db->query("SELECT quantity, name FROM products WHERE id = ?", [$item['id']])->getRowArray();
            $previous_stock = $stockResult['quantity'];
            $new_stock = $previous_stock - $item['quantity'];
            
            // Insert sale item
            $itemSql = "INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) 
                        VALUES (?, ?, ?, ?, ?)";
            
            $db->query($itemSql, [
                $saleId, $item['id'], $item['quantity'], 
                $item['price'], $item['price'] * $item['quantity']
            ]);
            
            // Update product stock
            $stockSql = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
            $db->query($stockSql, [$item['quantity'], $item['id']]);
            
            // Log stock movement
            $this->logStockMovement($item['id'], 'out', $item['quantity'], $previous_stock, $new_stock, "Sale #$invoiceNo");
            
            $totalItems += $item['quantity'];
        }
        
        $db->transComplete();
        
        if ($db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaction failed']);
        }
        
        // Log activity
        $this->logActivity('Complete Sale', "Sale #$invoiceNo - Total: ₱$grand_total - Items: $totalItems - Customer: $customer_name");
        
        return $this->response->setJSON(['success' => true, 'invoice_no' => $invoiceNo]);
    }
    
    public function invoice($invoice_no)
    {
        $db = \Config\Database::connect();
        
        $sale = $db->query("SELECT * FROM sales WHERE invoice_no = ?", [$invoice_no])->getRowArray();
        
        if (!$sale) {
            return redirect()->to('/sales')->with('error', 'Sale not found');
        }
        
        $items = $db->query("
            SELECT si.*, p.name 
            FROM sale_items si 
            JOIN products p ON p.id = si.product_id 
            WHERE si.sale_id = ?
        ", [$sale['id']])->getResultArray();
        
        $data['sale'] = $sale;
        $data['items'] = $items;
        $data['title'] = 'Invoice - MixMixStore';
        
        // Log viewing invoice
        $this->logActivity('View Invoice', "Viewed invoice #$invoice_no");
        
        return view('sales/invoice', $data);
    }
}