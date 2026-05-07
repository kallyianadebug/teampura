<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Get search keyword
        $search = $this->request->getGet('search');
        
        // Get total products
        $totalProducts = $db->query("SELECT COUNT(*) as count FROM products")->getRowArray();
        
        // Get low stock items
        $lowStock = $db->query("SELECT COUNT(*) as count FROM products WHERE quantity <= min_stock")->getRowArray();
        
        // Get today's sales
        $todaySales = $db->query("SELECT COALESCE(SUM(grand_total), 0) as total FROM sales WHERE DATE(sale_date) = CURDATE()")->getRowArray();
        
        // Get today's transactions
        $todayTransactions = $db->query("SELECT COUNT(*) as count FROM sales WHERE DATE(sale_date) = CURDATE()")->getRowArray();
        
        // Get recent sales
        $recentSales = $db->query("
            SELECT s.*, u.name as cashier 
            FROM sales s 
            LEFT JOIN users u ON u.id = s.user_id 
            ORDER BY s.id DESC 
            LIMIT 5
        ")->getResultArray();
        
        // Get low stock products
        $lowStockProducts = $db->query("
            SELECT * FROM products 
            WHERE quantity <= min_stock 
            ORDER BY quantity ASC 
            LIMIT 5
        ")->getResultArray();
        
        // Get chart data for last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $sales = $db->query("SELECT COALESCE(SUM(grand_total), 0) as total FROM sales WHERE DATE(sale_date) = '$date'")->getRowArray();
            $chartData[] = [
                'date' => date('M d', strtotime($date)),
                'total' => floatval($sales['total'])
            ];
        }
        
        // SEARCH RESULTS - Products and Categories only
        $searchResults = [];
        
        if (!empty($search)) {
            // Search Products
            $products = $db->query("
                SELECT p.id, p.name, p.product_code, p.price, p.quantity, p.unit, 
                       c.name as category_name, 'product' as type 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.name LIKE ? OR p.product_code LIKE ?
                LIMIT 20
            ", ["%$search%", "%$search%"])->getResultArray();
            
            // Search Categories
            $categories = $db->query("
                SELECT id, name, description, 'category' as type 
                FROM categories 
                WHERE name LIKE ? OR description LIKE ?
                LIMIT 20
            ", ["%$search%", "%$search%"])->getResultArray();
            
            // Combine results
            $searchResults = array_merge($products, $categories);
        }
        
        $data = [
            'total_products' => $totalProducts['count'] ?? 0,
            'low_stock' => $lowStock['count'] ?? 0,
            'total_sales_today' => $todaySales['total'] ?? 0,
            'today_transactions' => $todayTransactions['count'] ?? 0,
            'recent_sales' => $recentSales,
            'low_stock_products' => $lowStockProducts,
            'chart_data' => $chartData,
            'search_results' => $searchResults,
            'search' => $search,
            'title' => 'Dashboard'
        ];
        
        return view('dashboard', $data);
    }
}