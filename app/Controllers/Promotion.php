<?php

namespace App\Controllers;

use App\Models\PromotionModel;
use App\Models\ActivityLogModel;

class Promotion extends BaseController
{
    public function index()
    {
        $promotionModel = new PromotionModel();
        
        $data['promotions'] = $promotionModel->getPromotionsWithCreator();
        $data['active_promotions'] = $promotionModel->getActivePromotions();
        $data['upcoming_promotions'] = $promotionModel->getUpcomingPromotions();
        $data['title'] = 'Promotion Management';
        
        return view('promotion/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Promotion';
        return view('promotion/create', $data);
    }

    public function store()
    {
        $promotionModel = new PromotionModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'promotion_code' => $promotionModel->generatePromotionCode(),
            'promotion_name' => $this->request->getPost('promotion_name'),
            'description' => $this->request->getPost('description'),
            'promotion_type' => $this->request->getPost('promotion_type'),
            'discount_type' => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'min_purchase' => $this->request->getPost('min_purchase'),
            'max_discount' => $this->request->getPost('max_discount'),
            'applicable_products' => $this->request->getPost('applicable_products'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'usage_limit' => $this->request->getPost('usage_limit'),
            'usage_count' => 0,
            'is_active' => 1,
            'created_by' => session()->get('user_id'),
        ];

        if ($promotionModel->insert($data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'promotion',
                'Created promotion: ' . $data['promotion_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Promotion created successfully']);
            }
            
            return redirect()->to('/promotion')->with('success', 'Promotion created successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create promotion']);
        }

        return redirect()->back()->with('error', 'Failed to create promotion');
    }

    public function edit($id)
    {
        $promotionModel = new PromotionModel();
        $data['promotion'] = $promotionModel->getPromotionsWithCreator($id);
        $data['title'] = 'Edit Promotion';
        
        if (!$data['promotion']) {
            return redirect()->to('/promotion')->with('error', 'Promotion not found');
        }
        
        return view('promotion/edit', $data);
    }

    public function update($id)
    {
        $promotionModel = new PromotionModel();
        $activityLogModel = new ActivityLogModel();

        $promotion = $promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/promotion')->with('error', 'Promotion not found');
        }

        $data = [
            'promotion_name' => $this->request->getPost('promotion_name'),
            'description' => $this->request->getPost('description'),
            'promotion_type' => $this->request->getPost('promotion_type'),
            'discount_type' => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'min_purchase' => $this->request->getPost('min_purchase'),
            'max_discount' => $this->request->getPost('max_discount'),
            'applicable_products' => $this->request->getPost('applicable_products'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'usage_limit' => $this->request->getPost('usage_limit'),
        ];

        if ($promotionModel->update($id, $data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'promotion',
                'Updated promotion: ' . $data['promotion_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Promotion updated successfully']);
            }
            
            return redirect()->to('/promotion')->with('success', 'Promotion updated successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update promotion']);
        }

        return redirect()->back()->with('error', 'Failed to update promotion');
    }

    public function delete($id)
    {
        $promotionModel = new PromotionModel();
        $activityLogModel = new ActivityLogModel();
        
        $promotion = $promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/promotion')->with('error', 'Promotion not found');
        }

        if ($promotionModel->delete($id)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'promotion',
                'Deleted promotion: ' . $promotion['promotion_name']
            );
            return redirect()->to('/promotion')->with('success', 'Promotion deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete promotion');
    }

    public function toggleStatus($id)
    {
        $promotionModel = new PromotionModel();
        $activityLogModel = new ActivityLogModel();
        
        $promotion = $promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/promotion')->with('error', 'Promotion not found');
        }

        $newStatus = !$promotion['is_active'];
        
        if ($promotionModel->update($id, ['is_active' => $newStatus])) {
            $statusText = $newStatus ? 'activated' : 'deactivated';
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'toggle_status',
                'promotion',
                "Promotion {$statusText}: " . $promotion['promotion_name']
            );
            return redirect()->to('/promotion')->with('success', 'Promotion status updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update promotion status');
    }

    public function validatePromotion()
    {
        $promotionModel = new PromotionModel();
        
        $promotionCode = $this->request->getPost('promotion_code');
        $purchaseAmount = $this->request->getPost('purchase_amount');
        
        $promotion = $promotionModel->isValidPromotion($promotionCode);
        
        if (!$promotion) {
            return $this->response->setJSON([
                'valid' => false,
                'message' => 'Invalid or expired promotion code'
            ]);
        }

        $discount = 0;
        if ($promotion['min_purchase'] && $purchaseAmount < $promotion['min_purchase']) {
            return $this->response->setJSON([
                'valid' => false,
                'message' => 'Minimum purchase amount not met'
            ]);
        }

        if ($promotion['discount_type'] == 'percentage') {
            $discount = $purchaseAmount * ($promotion['discount_value'] / 100);
            if ($promotion['max_discount'] && $discount > $promotion['max_discount']) {
                $discount = $promotion['max_discount'];
            }
        } else {
            $discount = $promotion['discount_value'];
        }

        return $this->response->setJSON([
            'valid' => true,
            'discount' => $discount,
            'final_amount' => $purchaseAmount - $discount,
            'promotion_name' => $promotion['promotion_name']
        ]);
    }

    public function report()
    {
        $promotionModel = new PromotionModel();
        
        $data['active_promotions'] = $promotionModel->getActivePromotions();
        $data['expired_promotions'] = $promotionModel->getExpiredPromotions();
        $data['upcoming_promotions'] = $promotionModel->getUpcomingPromotions();
        $data['title'] = 'Promotion Report';
        
        return view('promotion/report', $data);
    }

    public function getData($id)
    {
        $promotionModel = new PromotionModel();
        $promotion = $promotionModel->getPromotionsWithCreator($id);
        
        if (!$promotion) {
            return $this->response->setJSON(['success' => false, 'message' => 'Promotion not found']);
        }
        
        return $this->response->setJSON(['success' => true, 'data' => $promotion]);
    }
}
