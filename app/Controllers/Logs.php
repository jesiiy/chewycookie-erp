<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class Logs extends BaseController
{
    public function index()
    {
        $activityLogModel = new ActivityLogModel();
        
        $module = $this->request->getGet('module');
        $limit = (int)($this->request->getGet('limit') ?? 50);
        $currentUser = session()->get('user_id');
        $isAdmin = session()->get('role') === 'admin';
        
        if ($module) {
            $data['logs'] = $activityLogModel->getLogsByModule($module, $limit, $currentUser, $isAdmin);
        } else {
            $data['logs'] = $activityLogModel->getRecentLogs($limit, $currentUser, $isAdmin);
        }
        
        $data['modules'] = [
            'auth' => 'Authentication',
            'money' => 'Money Management',
            'transaction' => 'Transactions',
            'storage' => 'Storage Management',
            'hr' => 'Human Resources',
            'promotion' => 'Promotions',
            'user' => 'User Management',
        ];
        
        $data['selected_module'] = $module;
        $data['limit'] = $limit;
        $data['title'] = 'Activity Logs';
        
        return view('logs/index', $data);
    }

    public function search()
    {
        $activityLogModel = new ActivityLogModel();
        
        $search = $this->request->getGet('search');
        $module = $this->request->getGet('module');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $currentUser = session()->get('user_id');
        $isAdmin = session()->get('role') === 'admin';
        
        $query = $activityLogModel->select('activity_logs.*, users.full_name, users.username')
            ->join('users', 'users.id = activity_logs.user_id', 'left');
        
        // Non-admin users can only see their own logs
        if (!$isAdmin) {
            $query->where('activity_logs.user_id', $currentUser);
        }
        
        if ($search) {
            $query->groupStart()
                ->like('activity_logs.action', $search)
                ->orLike('activity_logs.description', $search)
                ->orLike('users.full_name', $search)
                ->orLike('users.username', $search)
                ->groupEnd();
        }
        
        if ($module) {
            $query->where('activity_logs.module', $module);
        }
        
        if ($dateFrom) {
            $query->where('activity_logs.created_at >=', $dateFrom . ' 00:00:00');
        }
        
        if ($dateTo) {
            $query->where('activity_logs.created_at <=', $dateTo . ' 23:59:59');
        }
        
        $data['logs'] = $query->orderBy('activity_logs.created_at', 'DESC')
            ->limit(100)
            ->get()
            ->getResultArray();
        
        $data['modules'] = [
            'auth' => 'Authentication',
            'money' => 'Money Management',
            'transaction' => 'Transactions',
            'storage' => 'Storage Management',
            'hr' => 'Human Resources',
            'promotion' => 'Promotions',
            'user' => 'User Management',
        ];
        
        $data['search_params'] = [
            'search' => $search,
            'module' => $module,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
        
        $data['title'] = 'Search Activity Logs';
        
        return view('logs/search', $data);
    }

    public function clear()
    {
        // Only admin users can clear logs
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/logs')->with('error', 'Only administrators can clear activity logs');
        }
        
        $activityLogModel = new ActivityLogModel();
        
        $days = $this->request->getPost('days') ?: 30;
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        $deleted = $activityLogModel->where('created_at <', $cutoffDate)->delete();
        
        return redirect()->to('/logs')->with('success', "Cleared $deleted old log entries");
    }
}
