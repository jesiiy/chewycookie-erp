<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\ActivityLogModel;

class Money extends BaseController
{
    public function index()
    {
        $accountModel = new AccountModel();
        
        $data['accounts'] = $accountModel->getActiveAccounts();
        $data['total_balance'] = $accountModel->getTotalBalance();
        $data['title'] = 'Money Management';
        
        return view('money/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Account';
        return view('money/create', $data);
    }

    public function store()
    {
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'account_name' => $this->request->getPost('account_name'),
            'account_number' => $this->request->getPost('account_number'),
            'account_type' => $this->request->getPost('account_type'),
            'bank_name' => $this->request->getPost('bank_name'),
            'balance' => $this->request->getPost('balance'),
            'currency' => $this->request->getPost('currency'),
            'is_active' => 1,
        ];

        if ($accountModel->insert($data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'money',
                'Created account: ' . $data['account_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Account created successfully']);
            }
            
            return redirect()->to('/money')->with('success', 'Account created successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create account']);
        }

        return redirect()->back()->with('error', 'Failed to create account');
    }

    public function edit($id)
    {
        $accountModel = new AccountModel();
        $data['account'] = $accountModel->find($id);
        $data['title'] = 'Edit Account';
        
        if (!$data['account']) {
            return redirect()->to('/money')->with('error', 'Account not found');
        }
        
        return view('money/edit', $data);
    }

    public function update($id)
    {
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'account_name' => $this->request->getPost('account_name'),
            'account_number' => $this->request->getPost('account_number'),
            'account_type' => $this->request->getPost('account_type'),
            'bank_name' => $this->request->getPost('bank_name'),
            'balance' => $this->request->getPost('balance'),
            'currency' => $this->request->getPost('currency'),
        ];

        if ($accountModel->update($id, $data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'money',
                'Updated account: ' . $data['account_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Account updated successfully']);
            }
            
            return redirect()->to('/money')->with('success', 'Account updated successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update account']);
        }

        return redirect()->back()->with('error', 'Failed to update account');
    }

    public function delete($id)
    {
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();
        
        $account = $accountModel->find($id);
        if (!$account) {
            return redirect()->to('/money')->with('error', 'Account not found');
        }

        if ($accountModel->delete($id)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'money',
                'Deleted account: ' . $account['account_name']
            );
            return redirect()->to('/money')->with('success', 'Account deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete account');
    }

    public function detail($id)
    {
        $accountModel = new AccountModel();
        $transactionModel = new \App\Models\TransactionModel();
        
        $data['account'] = $accountModel->find($id);
        $data['transactions'] = $transactionModel->where('account_id', $id)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();
        $data['title'] = 'Account Detail';
        
        if (!$data['account']) {
            return redirect()->to('/money')->with('error', 'Account not found');
        }
        
        return view('money/detail', $data);
    }

    public function getData($id)
    {
        $accountModel = new AccountModel();
        $account = $accountModel->find($id);
        
        if (!$account) {
            return $this->response->setJSON(['success' => false, 'message' => 'Account not found']);
        }
        
        return $this->response->setJSON(['success' => true, 'data' => $account]);
    }

    public function getAccounts()
    {
        $accountModel = new AccountModel();
        $accounts = $accountModel->getActiveAccounts();
        
        return $this->response->setJSON($accounts);
    }
}
