<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['transaction_number', 'account_id', 'transaction_type', 'category', 'amount', 'description', 'transaction_date', 'reference_number', 'attachment', 'created_by'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTransactionsWithAccount($limit = 50, $offset = 0)
    {
        return $this->select('transactions.*, accounts.account_name, accounts.account_type')
            ->join('accounts', 'accounts.id = transactions.account_id')
            ->orderBy('transactions.created_at', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();
    }

    public function getTransactionsByDateRange($startDate, $endDate)
    {
        return $this->select('transactions.*, accounts.account_name')
            ->join('accounts', 'accounts.id = transactions.account_id')
            ->where('transactions.transaction_date >=', $startDate)
            ->where('transactions.transaction_date <=', $endDate)
            ->orderBy('transactions.transaction_date', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getTransactionSummary($startDate, $endDate)
    {
        $incomeRow = $this->selectSum('amount')
            ->where('transaction_type', 'income')
            ->where('transaction_date >=', $startDate)
            ->where('transaction_date <=', $endDate)
            ->get()
            ->getRow();
        
        $expenseRow = $this->selectSum('amount')
            ->where('transaction_type', 'expense')
            ->where('transaction_date >=', $startDate)
            ->where('transaction_date <=', $endDate)
            ->get()
            ->getRow();
        
        $income = $incomeRow ? $incomeRow->amount : 0;
        $expense = $expenseRow ? $expenseRow->amount : 0;

        return [
            'income' => $income,
            'expense' => $expense,
            'net' => $income - $expense
        ];
    }

    public function generateTransactionNumber()
    {
        $prefix = 'TRX' . date('Ymd');
        $lastTransaction = $this->like('transaction_number', $prefix, 'after')
            ->orderBy('transaction_number', 'DESC')
            ->first();

        if ($lastTransaction && isset($lastTransaction['transaction_number'])) {
            $lastNumber = (int) substr($lastTransaction['transaction_number'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
