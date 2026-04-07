<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ActivityLogModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->getUserByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_active']) {
                return redirect()->back()->with('error', 'Your account is inactive');
            }

            session()->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'role' => $user['role'],
                'logged_in' => true
            ]);

            $userModel->updateLastLogin($user['id']);
            $activityLogModel->logActivity($user['id'], 'login', 'auth', 'User logged in');

            return redirect()->to('/dashboard')->with('success', 'Login successful');
        }

        return redirect()->back()->with('error', 'Invalid username or password');
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        $activityLogModel = new ActivityLogModel();
        
        if ($userId) {
            $activityLogModel->logActivity($userId, 'logout', 'auth', 'User logged out');
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully');
    }

    public function profile()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        
        $data['user'] = $userModel->find($userId);
        
        return view('auth/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        $userId = session()->get('user_id');

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $data);
        $activityLogModel->logActivity($userId, 'update', 'auth', 'Profile updated');

        return redirect()->to('/auth/profile')->with('success', 'Profile updated successfully');
    }
}
