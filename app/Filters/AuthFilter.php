<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Please login to continue');
        }

        if ($arguments) {
            $userModel = new \App\Models\UserModel();
            $userId = session()->get('user_id');
            
            foreach ($arguments as $permission) {
                if (!$userModel->hasPermission($userId, $permission)) {
                    return redirect()->to('/dashboard')->with('error', 'You do not have permission to access this page');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
