<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied!');
        }
        
        $model = new UserModel();
        $data['users'] = $model->findAll();
        $data['title'] = 'Users - MixMixStore';
        return view('users/index', $data);
    }
    
    public function store()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied!');
        }
        
        $model = new UserModel();
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ?: 1
        ];
        
        if ($model->save($data)) {
            $this->logActivity('Add User', 'Added user: ' . $data['username']);
            session()->setFlashdata('success', 'User added successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to add user!');
        }
        
        return redirect()->to('/users');
    }
    
    public function update($id)
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied!');
        }
        
        $model = new UserModel();
        $user = $model->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found!');
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active')
        ];
        
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        
        if ($model->update($id, $data)) {
            $this->logActivity('Update User', 'Updated user: ' . $data['username']);
            session()->setFlashdata('success', 'User updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update user!');
        }
        
        return redirect()->to('/users');
    }
    
    public function delete($id)
    {
        if (session()->get('user_role') != 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
        }
        
        $model = new UserModel();
        $user = $model->find($id);
        
        if ($user && $model->delete($id)) {
            $this->logActivity('Delete User', 'Deleted user: ' . $user['username']);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}