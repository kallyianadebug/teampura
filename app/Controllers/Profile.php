<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $user = $db->query("SELECT * FROM users WHERE id = ?", [session()->get('user_id')])->getRowArray();
        
        $data['user'] = $user;
        $data['title'] = 'Profile';
        return view('profile/index', $data);
    }
    
    public function update()
    {
        $db = \Config\Database::connect();
        $user_id = session()->get('user_id');
        
        $name = $this->request->getPost('full_name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');
        
        if (!empty($password)) {
            // Check if passwords match
            if ($password !== $confirm_password) {
                return redirect()->to('/profile')->with('error', 'Passwords do not match');
            }
            
            // Save password as MD5 hash
            $hashed_password = md5($password);
            $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
            $result = $db->query($sql, [$name, $email, $hashed_password, $user_id]);
        } else {
            $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
            $result = $db->query($sql, [$name, $email, $user_id]);
        }
        
        if ($result) {
            // Update session
            session()->set('user_name', $name);
            session()->set('user_email', $email);
            
            return redirect()->to('/profile')->with('success', 'Profile updated successfully');
        } else {
            return redirect()->to('/profile')->with('error', 'Failed to update profile');
        }
    }
}