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
            if (password_verify($password, $user['password']) || md5($password) == $user['password']) {
                $ses_data = [
                    'user_id' => $user['id'],
                    'user_name' => $user['name'],
                    'user_email' => $user['email'],
                    'user_role' => $user['role'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                
                // Log login activity
                $this->logActivity('Login', "User {$user['name']} logged in successfully");
                
                return redirect()->to('/dashboard');
            } else {
                $this->logActivity('Failed Login', "Failed login attempt for email: $email");
                $session->setFlashdata('error', 'Incorrect password');
                return redirect()->to('/login');
            }
        } else {
            $this->logActivity('Failed Login', "Login attempt with non-existent email: $email");
            $session->setFlashdata('error', 'Email not found');
            return redirect()->to('/login');
        }
    }
    
    public function logout()
    {
        $this->logActivity('Logout', "User logged out");
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully');
    }
}