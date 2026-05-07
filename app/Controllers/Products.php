<?php

namespace App\Controllers;

class Products extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $search = $this->request->getGet('search');
        
        if ($search) {
            $products = $db->query("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.name LIKE ? OR p.product_code LIKE ? OR c.name LIKE ?
                ORDER BY p.id DESC
            ", ["%$search%", "%$search%", "%$search%"])->getResultArray();
        } else {
            $products = $db->query("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.id DESC
            ")->getResultArray();
        }
        
        $categories = $db->query("SELECT * FROM categories ORDER BY name")->getResultArray();
        
        $data['products'] = $products;
        $data['categories'] = $categories;
        $data['search'] = $search;
        $data['title'] = 'Products';
        
        return view('products/index', $data);
    }
    
    public function store()
    {
        $db = \Config\Database::connect();
        
        $product_code = $this->request->getPost('product_code');
        $name = $this->request->getPost('name');
        $category_id = $this->request->getPost('category_id') ?: null;
        $price = floatval($this->request->getPost('price'));
        $quantity = intval($this->request->getPost('quantity'));
        $unit = $this->request->getPost('unit') ?: 'piece';
        
        $sql = "INSERT INTO products (product_code, name, category_id, price, quantity, unit) VALUES (?, ?, ?, ?, ?, ?)";
        $result = $db->query($sql, [$product_code, $name, $category_id, $price, $quantity, $unit]);
        
        if ($result) {
            $product_id = $db->insertID();
            $this->logActivity('Add Product', "Added product: $name");
            $this->logStockMovement($product_id, 'in', $quantity, 0, $quantity, 'Initial stock');
            return redirect()->to('/products')->with('success', 'Product added');
        }
        return redirect()->to('/products')->with('error', 'Failed to add');
    }
    
    public function update($id)
    {
        $db = \Config\Database::connect();
        $current = $db->query("SELECT name, quantity FROM products WHERE id = ?", [$id])->getRowArray();
        
        $product_code = $this->request->getPost('product_code');
        $name = $this->request->getPost('name');
        $category_id = $this->request->getPost('category_id') ?: null;
        $price = floatval($this->request->getPost('price'));
        $quantity = intval($this->request->getPost('quantity'));
        $unit = $this->request->getPost('unit') ?: 'piece';
        
        $sql = "UPDATE products SET product_code = ?, name = ?, category_id = ?, price = ?, quantity = ?, unit = ? WHERE id = ?";
        $result = $db->query($sql, [$product_code, $name, $category_id, $price, $quantity, $unit, $id]);
        
        if ($result && $current && $current['quantity'] != $quantity) {
            $difference = $quantity - $current['quantity'];
            $type = ($difference > 0) ? 'in' : 'out';
            $this->logStockMovement($id, $type, abs($difference), $current['quantity'], $quantity, 'Stock adjustment');
            $this->logActivity('Update Product', "Updated product: $name");
        }
        
        return $this->response->setJSON(['success' => $result]);
    }
    
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $product = $db->query("SELECT name FROM products WHERE id = ?", [$id])->getRowArray();
        
        $result = $db->query("DELETE FROM products WHERE id = ?", [$id]);
        
        if ($result) {
            $this->logActivity('Delete Product', "Deleted product: " . ($product['name'] ?? 'Unknown'));
        }
        
        return $this->response->setJSON(['success' => $result]);
    }
}