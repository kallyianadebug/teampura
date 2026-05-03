<?php

namespace App\Controllers;

class Logs extends BaseController
{
    public function index()
    {
        // Only admin can view logs
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $db = \Config\Database::connect();
        $logs = $db->query("
            SELECT l.*, u.name as user_name 
            FROM activity_logs l 
            LEFT JOIN users u ON u.id = l.user_id 
            ORDER BY l.id DESC 
            LIMIT 100
        ")->getResultArray();
        
        $data['logs'] = $logs;
        $data['title'] = 'Activity Logs - MixMixStore';
        return view('logs/index', $data);
    }
}