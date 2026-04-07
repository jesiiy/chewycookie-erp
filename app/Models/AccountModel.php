<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table = 'accounts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['account_name', 'account_number', 'account_type', 'bank_name', 'balance', 'currency', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveAccounts()
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function getTotalBalance()
    {
        $row = $this->selectSum('balance')->where('is_active', 1)->get()->getRow();
        return $row ? $row->balance : 0;
    }

    public function updateBalance($accountId, $amount, $type = 'add')
    {
        $account = $this->find($accountId);
        if ($account) {
            $newBalance = $type == 'add' ? 
                $account['balance'] + $amount : 
                $account['balance'] - $amount;
            
            return $this->update($accountId, ['balance' => $newBalance]);
        }
        return false;
    }
}
