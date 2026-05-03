<?php

namespace App\Controllers;

class Test extends BaseController
{
    public function products()
    {
        echo "<h1>Products CRUD Test</h1>";
        
        $db = \Config\Database::connect();
        
        // Test 1: Get all products
        echo "<h3>1. Current Products:</h3>";
        $products = $db->query("SELECT * FROM products")->getResultArray();
        if ($products) {
            foreach ($products as $p) {
                echo "ID: {$p['id']} - Name: {$p['name']} - Price: {$p['price']} - Stock: {$p['quantity']}<br>";
            }
        } else {
            echo "No products found<br>";
        }
        
        // Test 2: Try to insert a test product
        echo "<h3>2. Test Insert:</h3>";
        $testCode = 'TEST' . rand(100, 999);
        $insertSql = "INSERT INTO products (product_code, name, price, quantity, unit) 
                      VALUES (?, ?, ?, ?, ?)";
        
        $result = $db->query($insertSql, [$testCode, 'Test Product', 10.00, 5, 'piece']);
        
        if ($result) {
            $newId = $db->insertID();
            echo "✅ Insert successful! New product ID: $newId<br>";
            
            // Test 3: Try to update
            echo "<h3>3. Test Update:</h3>";
            $updateSql = "UPDATE products SET price = ? WHERE id = ?";
            $updateResult = $db->query($updateSql, [15.00, $newId]);
            
            if ($updateResult) {
                echo "✅ Update successful!<br>";
            } else {
                echo "❌ Update failed<br>";
            }
            
            // Test 4: Try to delete
            echo "<h3>4. Test Delete:</h3>";
            $deleteSql = "DELETE FROM products WHERE id = ?";
            $deleteResult = $db->query($deleteSql, [$newId]);
            
            if ($deleteResult) {
                echo "✅ Delete successful!<br>";
            } else {
                echo "❌ Delete failed<br>";
            }
            
        } else {
            echo "❌ Insert failed: " . print_r($db->error(), true) . "<br>";
        }
        
        echo "<hr>";
        echo "<p>If all tests passed (✅), the issue is with the controller or view.</p>";
        echo "<p>If any test failed (❌), the issue is with the database.</p>";
    }
    
    public function categories()
    {
        echo "<h1>Categories CRUD Test</h1>";
        
        $db = \Config\Database::connect();
        
        // Test 1: Get all categories
        echo "<h3>1. Current Categories:</h3>";
        $categories = $db->query("SELECT * FROM categories")->getResultArray();
        if ($categories) {
            foreach ($categories as $c) {
                echo "ID: {$c['id']} - Name: {$c['name']}<br>";
            }
        } else {
            echo "No categories found<br>";
        }
        
        // Test 2: Try to insert a test category
        echo "<h3>2. Test Insert:</h3>";
        $insertSql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $result = $db->query($insertSql, ['Test Category', 'This is a test']);
        
        if ($result) {
            $newId = $db->insertID();
            echo "✅ Insert successful! New category ID: $newId<br>";
            
            // Test 3: Try to update
            echo "<h3>3. Test Update:</h3>";
            $updateSql = "UPDATE categories SET name = ? WHERE id = ?";
            $updateResult = $db->query($updateSql, ['Updated Test Category', $newId]);
            
            if ($updateResult) {
                echo "✅ Update successful!<br>";
            } else {
                echo "❌ Update failed<br>";
            }
            
            // Test 4: Try to delete
            echo "<h3>4. Test Delete:</h3>";
            $deleteSql = "DELETE FROM categories WHERE id = ?";
            $deleteResult = $db->query($deleteSql, [$newId]);
            
            if ($deleteResult) {
                echo "✅ Delete successful!<br>";
            } else {
                echo "❌ Delete failed<br>";
            }
            
        } else {
            echo "❌ Insert failed: " . print_r($db->error(), true) . "<br>";
        }
    }
}