<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class BaseController extends Controller
{
    protected $helpers = ['url', 'form'];
    protected $session;
    protected $db;
    
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        
        // Check authentication
        $currentUri = service('uri')->getSegment(1);
        $publicRoutes = ['', 'login', 'auth'];
        
        if (!in_array($currentUri, $publicRoutes) && $currentUri !== null) {
            if (!$this->session->get('isLoggedIn')) {
                header('Location: ' . base_url('/login'));
                exit();
            }
        }
    }
    
    // Log activity function
    protected function logActivity($action, $description = null)
    {
        if ($this->session->get('isLoggedIn')) {
            try {
                $sql = "INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)";
                $this->db->query($sql, [
                    $this->session->get('user_id'),
                    $action,
                    $description,
                    $this->request->getIPAddress()
                ]);
            } catch (\Exception $e) {
                // Silently fail if logging doesn't work
            }
        }
    }
    
    // Log stock movement
    protected function logStockMovement($product_id, $type, $quantity, $previous_stock, $new_stock, $reason = null)
    {
        try {
            $sql = "INSERT INTO stock_movements (product_id, user_id, type, quantity, previous_stock, new_stock, reason) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $this->db->query($sql, [
                $product_id,
                $this->session->get('user_id'),
                $type,
                $quantity,
                $previous_stock,
                $new_stock,
                $reason
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }
}