<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\WbProductModel;
use App\Models\WbSaleModel;

class Api extends BaseController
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

    public function syncWbData()
    {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user || !$user['wb_api_key']) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'API ключ Wildberries не настроен'
            ], 400);
        }

        try {
            // Здесь будет интеграция с API Wildberries
            // Пока создадим тестовые данные
            $this->createTestData($userId);

            return $this->jsonResponse([
                'success' => true,
                'message' => 'Данные успешно синхронизированы'
            ]);

        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Ошибка синхронизации: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getProducts()
    {
        $userId = $this->session->get('user_id');
        $products = $this->productModel->getProductsByUser($userId);

        return $this->jsonResponse([
            'success' => true,
            'data' => $products
        ]);
    }

    public function getSales()
    {
        $userId = $this->session->get('user_id');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');

        $sales = $this->saleModel->getSalesByUser($userId, $dateFrom, $dateTo);

        return $this->jsonResponse([
            'success' => true,
            'data' => $sales
        ]);
    }

    private function createTestData($userId)
    {
        // Создаем тестовые товары
        $testProducts = [
            [
                'user_id' => $userId,
                'wb_id' => 123456789,
                'article' => 'TEST001',
                'title' => 'Тестовый товар 1',
                'brand' => 'Test Brand',
                'category' => 'Электроника',
                'price' => 1500.00,
                'discount' => 10,
                'rating' => 4.5,
                'feedbacks' => 25,
                'stocks' => 100
            ],
            [
                'user_id' => $userId,
                'wb_id' => 987654321,
                'article' => 'TEST002',
                'title' => 'Тестовый товар 2',
                'brand' => 'Test Brand',
                'category' => 'Одежда',
                'price' => 2500.00,
                'discount' => 15,
                'rating' => 4.8,
                'feedbacks' => 45,
                'stocks' => 50
            ]
        ];

        foreach ($testProducts as $product) {
            $existing = $this->productModel->where('user_id', $userId)
                                         ->where('wb_id', $product['wb_id'])
                                         ->first();
            if (!$existing) {
                $this->productModel->insert($product);
            }
        }

        // Создаем тестовые продажи за последние 30 дней
        for ($i = 30; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $salesCount = rand(0, 5);

            for ($j = 0; $j < $salesCount; $j++) {
                $product = $testProducts[array_rand($testProducts)];
                $price = $product['price'] * (1 - $product['discount'] / 100);
                
                $saleData = [
                    'user_id' => $userId,
                    'wb_id' => $product['wb_id'],
                    'article' => $product['article'],
                    'sale_date' => $date,
                    'quantity' => 1,
                    'price' => $price,
                    'commission' => $price * 0.15, // 15% комиссия WB
                    'profit' => $price * 0.85 - ($product['price'] * 0.6) // примерная прибыль
                ];

                $existing = $this->saleModel->where('user_id', $userId)
                                          ->where('wb_id', $product['wb_id'])
                                          ->where('sale_date', $date)
                                          ->first();
                if (!$existing) {
                    $this->saleModel->insert($saleData);
                }
            }
        }
    }
}