<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        $data['title'] = 'Login - MixMixStore';
        return view('login', $data);
    }
    
    public function authenticate()
    {
        $session = session();
        $db = \Config\Database::connect();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $db->query("SELECT * FROM users WHERE email = ?", [$email])->getRowArray();
        
        if ($user) {
            if (md5($password) == $user['password'] || $password == $user['password']) {
                $ses_data = [
                    'user_id' => $user['id'],
                    'user_name' => $user['name'] ?? 'MixMixStore',
                    'user_email' => $user['email'],
                    'user_role' => $user['role'] ?? 'admin',
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('error', 'Incorrect password');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Email not found');
            return redirect()->to('/login');
        }
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}