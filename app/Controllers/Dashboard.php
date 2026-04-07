<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Models\AccountModel;
use App\Models\TransactionModel;
use App\Models\ProductModel;
use App\Models\EmployeeModel;
use App\Models\PromotionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        $accountModel = new AccountModel();
        $transactionModel = new TransactionModel();
        $productModel = new ProductModel();
        $employeeModel = new EmployeeModel();
        $promotionModel = new PromotionModel();

        // Get summary data
        $balanceRow = $accountModel->selectSum('balance')->get()->getRow();
        $data['total_balance'] = $balanceRow ? $balanceRow->balance : 0;
        $data['total_transactions'] = $transactionModel->countAllResults();
        $data['total_products'] = $productModel->where('is_active', 1)->countAllResults();
        $data['total_employees'] = $employeeModel->where('status', 'active')->countAllResults();
        $data['active_promotions'] = $promotionModel->where('is_active', 1)->countAllResults();

        // Get recent transactions
        $data['recent_transactions'] = $transactionModel
            ->select('transactions.*, accounts.account_name')
            ->join('accounts', 'accounts.id = transactions.account_id')
            ->orderBy('transactions.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Get recent activities
        $data['recent_activities'] = $activityLogModel->getRecentLogs(5);

        // Get monthly transaction summary
        $incomeRow = $transactionModel
            ->selectSum('amount')
            ->where('transaction_type', 'income')
            ->where('MONTH(transaction_date)', date('m'))
            ->where('YEAR(transaction_date)', date('Y'))
            ->get()
            ->getRow();
        $data['monthly_income'] = $incomeRow ? $incomeRow->amount : 0;

        $expenseRow = $transactionModel
            ->selectSum('amount')
            ->where('transaction_type', 'expense')
            ->where('MONTH(transaction_date)', date('m'))
            ->where('YEAR(transaction_date)', date('Y'))
            ->get()
            ->getRow();
        $data['monthly_expense'] = $expenseRow ? $expenseRow->amount : 0;

        $data['title'] = 'Dashboard';
        $data['user'] = $userModel->find(session()->get('user_id'));

        return view('dashboard/index', $data);
    }
}
