<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\AccountModel;
use App\Models\ActivityLogModel;

class Transaction extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();
        $accountModel = new AccountModel();
        
        $data['transactions'] = $transactionModel->getTransactionsWithAccount();
        $data['accounts'] = $accountModel->getActiveAccounts();
        $data['title'] = 'Transaction Management';
        
        return view('transaction/index', $data);
    }

    public function create()
    {
        $accountModel = new AccountModel();
        $data['accounts'] = $accountModel->getActiveAccounts();
        $data['title'] = 'Add Transaction';
        
        return view('transaction/create', $data);
    }

    public function store()
    {
        $transactionModel = new TransactionModel();
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();

        $amount = $this->request->getPost('amount');
        $transactionType = $this->request->getPost('transaction_type');
        $accountId = (int) $this->request->getPost('account_id');

        // Validate required fields
        if (!$accountId || !$amount || !$transactionType) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Missing required fields']);
            }
            return redirect()->back()->with('error', 'Missing required fields');
        }

        $data = [
            'transaction_number' => $transactionModel->generateTransactionNumber(),
            'account_id' => $accountId,
            'transaction_type' => $transactionType,
            'category' => $this->request->getPost('category'),
            'amount' => (float) $amount,
            'description' => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date'),
            'reference_number' => $this->request->getPost('reference_number'),
            'created_by' => session()->get('user_id'),
        ];

        // Handle file upload
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/attachments', $newName);
            $data['attachment'] = $newName;
        }

        if ($transactionModel->insert($data)) {
            // Update account balance
            if ($transactionType == 'income') {
                $accountModel->updateBalance($accountId, $amount, 'add');
            } elseif ($transactionType == 'expense') {
                $accountModel->updateBalance($accountId, $amount, 'subtract');
            }

            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'transaction',
                'Created transaction: ' . $data['transaction_number']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Transaction created successfully']);
            }
            
            return redirect()->to('/transaction')->with('success', 'Transaction created successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create transaction']);
        }

        return redirect()->back()->with('error', 'Failed to create transaction');
    }

    public function edit($id)
    {
        $transactionModel = new TransactionModel();
        $accountModel = new AccountModel();
        
        $data['transaction'] = $transactionModel->find($id);
        $data['accounts'] = $accountModel->getActiveAccounts();
        $data['title'] = 'Edit Transaction';
        
        if (!$data['transaction']) {
            return redirect()->to('/transaction')->with('error', 'Transaction not found');
        }
        
        return view('transaction/edit', $data);
    }

    public function update($id)
    {
        $transactionModel = new TransactionModel();
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();

        $oldTransaction = $transactionModel->find($id);
        if (!$oldTransaction) {
            return redirect()->to('/transaction')->with('error', 'Transaction not found');
        }

        $amount = $this->request->getPost('amount');
        $transactionType = $this->request->getPost('transaction_type');
        $accountId = (int) $this->request->getPost('account_id');

        // Validate required fields
        if (!$accountId || !$amount || !$transactionType) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Missing required fields']);
            }
            return redirect()->back()->with('error', 'Missing required fields');
        }

        $data = [
            'account_id' => $accountId,
            'transaction_type' => $transactionType,
            'category' => $this->request->getPost('category'),
            'amount' => (float) $amount,
            'description' => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date'),
            'reference_number' => $this->request->getPost('reference_number'),
        ];

        // Handle file upload
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/attachments', $newName);
            $data['attachment'] = $newName;
        }

        if ($transactionModel->update($id, $data)) {
            // Update account balance (reverse old transaction first)
            if ($oldTransaction['transaction_type'] == 'income') {
                $accountModel->updateBalance($oldTransaction['account_id'], $oldTransaction['amount'], 'subtract');
            } elseif ($oldTransaction['transaction_type'] == 'expense') {
                $accountModel->updateBalance($oldTransaction['account_id'], $oldTransaction['amount'], 'add');
            }

            // Apply new transaction
            if ($transactionType == 'income') {
                $accountModel->updateBalance($accountId, $amount, 'add');
            } elseif ($transactionType == 'expense') {
                $accountModel->updateBalance($accountId, $amount, 'subtract');
            }

            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'transaction',
                'Updated transaction: ' . $oldTransaction['transaction_number']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Transaction updated successfully']);
            }
            
            return redirect()->to('/transaction')->with('success', 'Transaction updated successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update transaction']);
        }

        return redirect()->back()->with('error', 'Failed to update transaction');
    }

    public function delete($id)
    {
        $transactionModel = new TransactionModel();
        $accountModel = new AccountModel();
        $activityLogModel = new ActivityLogModel();
        
        $transaction = $transactionModel->find($id);
        if (!$transaction) {
            return redirect()->to('/transaction')->with('error', 'Transaction not found');
        }

        if ($transactionModel->delete($id)) {
            // Reverse the transaction effect on account balance
            if ($transaction['transaction_type'] == 'income') {
                $accountModel->updateBalance($transaction['account_id'], $transaction['amount'], 'subtract');
            } elseif ($transaction['transaction_type'] == 'expense') {
                $accountModel->updateBalance($transaction['account_id'], $transaction['amount'], 'add');
            }

            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'transaction',
                'Deleted transaction: ' . $transaction['transaction_number']
            );
            
            return redirect()->to('/transaction')->with('success', 'Transaction deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete transaction');
    }

    public function report()
    {
        $transactionModel = new TransactionModel();
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');

        $data['transactions'] = $transactionModel->getTransactionsByDateRange($startDate, $endDate);
        $data['summary'] = $transactionModel->getTransactionSummary($startDate, $endDate);
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['title'] = 'Transaction Report';
        
        return view('transaction/report', $data);
    }

    public function getData($id)
    {
        $transactionModel = new TransactionModel();
        $transaction = $transactionModel->find($id);
        
        if (!$transaction) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaction not found']);
        }
        
        return $this->response->setJSON(['success' => true, 'data' => $transaction]);
    }
}
