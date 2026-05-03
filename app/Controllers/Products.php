<?php

namespace App\Controllers;

class Products extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $products = $db->query("SELECT * FROM products ORDER BY id DESC")->getResultArray();
        
        $data['products'] = $products;
        $data['title'] = 'Products - MixMixStore';
        return view('products/index', $data);
    }
    
    public function store()
    {
        $db = \Config\Database::connect();
        
        $product_code = $this->request->getPost('product_code');
        $name = $this->request->getPost('name');
        $price = floatval($this->request->getPost('price'));
        $quantity = intval($this->request->getPost('quantity'));
        $unit = $this->request->getPost('unit') ?: 'piece';
        
        $sql = "INSERT INTO products (product_code, name, price, quantity, unit) VALUES (?, ?, ?, ?, ?)";
        $result = $db->query($sql, [$product_code, $name, $price, $quantity, $unit]);
        
        if ($result) {
            $product_id = $db->insertID();
            
            // Log activity
            $this->logActivity('Add Product', "Added product: $name (Qty: $quantity)");
            
            // Log stock movement
            $this->logStockMovement($product_id, 'in', $quantity, 0, $quantity, 'Initial stock');
            
            return redirect()->to('/products')->with('success', 'Product added successfully');
        } else {
            return redirect()->to('/products')->with('error', 'Failed to add product');
        }
    }
    
    public function update($id)
    {
        $db = \Config\Database::connect();
        
        // Get current product data
        $current = $db->query("SELECT name, quantity FROM products WHERE id = ?", [$id])->getRowArray();
        
        $product_code = $this->request->getPost('product_code');
        $name = $this->request->getPost('name');
        $price = floatval($this->request->getPost('price'));
        $quantity = intval($this->request->getPost('quantity'));
        $unit = $this->request->getPost('unit') ?: 'piece';
        
        $sql = "UPDATE products SET product_code = ?, name = ?, price = ?, quantity = ?, unit = ? WHERE id = ?";
        $result = $db->query($sql, [$product_code, $name, $price, $quantity, $unit, $id]);
        
        if ($result) {
            // Log stock movement if quantity changed
            if ($current && $current['quantity'] != $quantity) {
                $difference = $quantity - $current['quantity'];
                $type = ($difference > 0) ? 'in' : 'out';
                $this->logStockMovement($id, $type, abs($difference), $current['quantity'], $quantity, 'Stock adjustment via edit');
            }
            
            // Log activity
            $this->logActivity('Update Product', "Updated product: $name");
            
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }
    
    public function delete($id)
    {
        $db = \Config\Database::connect();
        
        // Get product name before delete
        $product = $db->query("SELECT name FROM products WHERE id = ?", [$id])->getRowArray();
        
        $sql = "DELETE FROM products WHERE id = ?";
        $result = $db->query($sql, [$id]);
        
        if ($result) {
            // Log activity
            $this->logActivity('Delete Product', "Deleted product: " . ($product['name'] ?? 'Unknown'));
            
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }
}