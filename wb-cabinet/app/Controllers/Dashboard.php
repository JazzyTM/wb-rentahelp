<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\WbProductModel;
use App\Models\WbSaleModel;

class Dashboard extends BaseController
{
    protected $userModel;
    protected $productModel;
    protected $saleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->productModel = new WbProductModel();
        $this->saleModel = new WbSaleModel();
    }

    public function index()
    {
        $userId = $this->session->get('user_id');
        $user = $this->getCurrentUser();

        // Получаем статистику
        $productStats = $this->productModel->getProductStats($userId);
        $salesStats = $this->saleModel->getSalesStats($userId, date('Y-m-01'), date('Y-m-d'));
        $dailySales = $this->saleModel->getDailySales($userId, 30);

        $data = [
            'user' => $user,
            'productStats' => $productStats,
            'salesStats' => $salesStats,
            'dailySales' => $dailySales,
            'title' => 'Дашборд'
        ];

        return view('dashboard/index', $data);
    }

    public function products()
    {
        $userId = $this->session->get('user_id');
        $products = $this->productModel->getProductsByUser($userId);

        $data = [
            'products' => $products,
            'title' => 'Товары'
        ];

        return view('dashboard/products', $data);
    }

    public function sales()
    {
        $userId = $this->session->get('user_id');
        
        $dateFrom = $this->request->getGet('date_from') ?: date('Y-m-01');
        $dateTo = $this->request->getGet('date_to') ?: date('Y-m-d');
        
        $sales = $this->saleModel->getSalesByUser($userId, $dateFrom, $dateTo);
        $salesStats = $this->saleModel->getSalesStats($userId, $dateFrom, $dateTo);

        $data = [
            'sales' => $sales,
            'salesStats' => $salesStats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'title' => 'Продажи'
        ];

        return view('dashboard/sales', $data);
    }

    public function settings()
    {
        $user = $this->getCurrentUser();

        if ($this->request->getMethod() === 'POST') {
            $updateData = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'wb_api_key' => $this->request->getPost('wb_api_key'),
                'wb_supplier_id' => $this->request->getPost('wb_supplier_id'),
            ];

            if ($this->userModel->update($user['id'], $updateData)) {
                $this->session->setFlashdata('success', 'Настройки сохранены!');
                return redirect()->to('/dashboard/settings');
            } else {
                $data['errors'] = $this->userModel->errors();
            }
        }

        $data['user'] = $user;
        $data['title'] = 'Настройки';

        return view('dashboard/settings', $data);
    }
}