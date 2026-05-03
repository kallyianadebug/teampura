<?php

namespace App\Controllers;

class Categories extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $categories = $db->query("SELECT * FROM categories ORDER BY id DESC")->getResultArray();
        
        $data['categories'] = $categories;
        $data['title'] = 'Categories - MixMixStore';
        return view('categories/index', $data);
    }
    
    public function store()
    {
        $db = \Config\Database::connect();
        
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $result = $db->query($sql, [$name, $description]);
        
        if ($result) {
            $this->logActivity('Add Category', "Added category: $name");
            return redirect()->to('/categories')->with('success', 'Category added successfully');
        } else {
            return redirect()->to('/categories')->with('error', 'Failed to add category');
        }
    }
    
    public function update($id)
    {
        $db = \Config\Database::connect();
        
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        
        $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
        $result = $db->query($sql, [$name, $description, $id]);
        
        if ($result) {
            $this->logActivity('Update Category', "Updated category: $name");
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }
    
    public function delete($id)
    {
        $db = \Config\Database::connect();
        
        // Get category name before delete
        $category = $db->query("SELECT name FROM categories WHERE id = ?", [$id])->getRowArray();
        
        $sql = "DELETE FROM categories WHERE id = ?";
        $result = $db->query($sql, [$id]);
        
        if ($result) {
            $this->logActivity('Delete Category', "Deleted category: " . ($category['name'] ?? 'Unknown'));
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }
}