<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Get total products
        $totalProducts = $db->query("SELECT COUNT(*) as count FROM products")->getRowArray();
        
        // Get low stock items (quantity <= min_stock)
        $lowStock = $db->query("SELECT COUNT(*) as count FROM products WHERE quantity <= min_stock")->getRowArray();
        
        // Get today's sales
        $todaySales = $db->query("SELECT SUM(grand_total) as total FROM sales WHERE DATE(sale_date) = CURDATE()")->getRowArray();
        
        // Get today's transactions count
        $todayTransactions = $db->query("SELECT COUNT(*) as count FROM sales WHERE DATE(sale_date) = CURDATE()")->getRowArray();
        
        // Get recent sales (last 5)
        $recentSales = $db->query("
            SELECT s.*, u.name as cashier 
            FROM sales s 
            LEFT JOIN users u ON u.id = s.user_id 
            ORDER BY s.id DESC 
            LIMIT 5
        ")->getResultArray();
        
        // Get low stock products for alert
        $lowStockProducts = $db->query("
            SELECT * FROM products 
            WHERE quantity <= min_stock 
            ORDER BY quantity ASC 
            LIMIT 5
        ")->getResultArray();
        
        // Get sales data for chart (last 7 days)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $sales = $db->query("
                SELECT COALESCE(SUM(grand_total), 0) as total 
                FROM sales 
                WHERE DATE(sale_date) = '$date'
            ")->getRowArray();
            $chartData[] = [
                'date' => date('M d', strtotime($date)),
                'total' => floatval($sales['total'])
            ];
        }
        
        $data = [
            'total_products' => $totalProducts['count'] ?? 0,
            'low_stock' => $lowStock['count'] ?? 0,
            'total_sales_today' => $todaySales['total'] ?? 0,
            'today_transactions' => $todayTransactions['count'] ?? 0,
            'recent_sales' => $recentSales,
            'low_stock_products' => $lowStockProducts,
            'chart_data' => $chartData,
            'title' => 'Dashboard - MixMixStore'
        ];
        
        return view('dashboard', $data);
    }
}