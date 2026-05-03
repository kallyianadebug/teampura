<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $data['user'] = $model->find(session()->get('user_id'));
        $data['title'] = 'Profile - MixMixStore';
        return view('profile/index', $data);
    }
    
    public function update()
    {
        $model = new UserModel();
        $user_id = session()->get('user_id');
        
        $data = [
            'name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email')
        ];
        
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        if ($model->update($user_id, $data)) {
            session()->set('user_name', $data['name']);
            session()->set('user_email', $data['email']);
            session()->setFlashdata('success', 'Profile updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update profile!');
        }
        
        return redirect()->to('/profile');
    }
}