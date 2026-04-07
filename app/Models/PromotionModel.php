<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table = 'promotions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['promotion_code', 'promotion_name', 'description', 'promotion_type', 'discount_type', 'discount_value', 'min_purchase', 'max_discount', 'applicable_products', 'start_date', 'end_date', 'usage_limit', 'usage_count', 'is_active', 'created_by'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActivePromotions()
    {
        $currentDate = date('Y-m-d');
        return $this->where('is_active', 1)
            ->where('start_date <=', $currentDate)
            ->where('end_date >=', $currentDate)
            ->findAll();
    }

    public function getUpcomingPromotions()
    {
        $currentDate = date('Y-m-d');
        return $this->where('is_active', 1)
            ->where('start_date >', $currentDate)
            ->findAll();
    }

    public function getExpiredPromotions()
    {
        $currentDate = date('Y-m-d');
        return $this->where('end_date <', $currentDate)
            ->findAll();
    }

    public function getPromotionsWithCreator($promotionId = null)
    {
        if ($promotionId) {
            return $this->select('promotions.*, users.full_name as created_by_name')
                ->join('users', 'users.id = promotions.created_by', 'left')
                ->where('promotions.id', $promotionId)
                ->first();
        } else {
            return $this->select('promotions.*, users.full_name as created_by_name')
                ->join('users', 'users.id = promotions.created_by', 'left')
                ->orderBy('promotions.created_at', 'DESC')
                ->findAll();
        }
    }

    public function generatePromotionCode()
    {
        $prefix = 'PROMO';
        $lastPromotion = $this->like('promotion_code', $prefix, 'after')
            ->orderBy('promotion_code', 'DESC')
            ->first();

        if ($lastPromotion) {
            $lastNumber = (int) substr($lastPromotion['promotion_code'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function incrementUsage($promotionId)
    {
        return $this->set('usage_count', 'usage_count + 1', false)
            ->where('id', $promotionId)
            ->update();
    }

    public function isValidPromotion($promotionCode)
    {
        $currentDate = date('Y-m-d');
        $promotion = $this->where('promotion_code', $promotionCode)
            ->where('is_active', 1)
            ->where('start_date <=', $currentDate)
            ->where('end_date >=', $currentDate)
            ->first();

        if (!$promotion) {
            return false;
        }

        if ($promotion['usage_limit'] && $promotion['usage_count'] >= $promotion['usage_limit']) {
            return false;
        }

        return $promotion;
    }
}
