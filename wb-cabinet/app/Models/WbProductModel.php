<?php

namespace App\Models;

use CodeIgniter\Model;

class WbProductModel extends Model
{
    protected $table = 'wb_products';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id', 'wb_id', 'article', 'title', 'brand', 
        'category', 'price', 'discount', 'rating', 'feedbacks', 'stocks'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getProductsByUser($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }

    public function getProductStats($userId)
    {
        return $this->select('
            COUNT(*) as total_products,
            AVG(rating) as avg_rating,
            SUM(stocks) as total_stocks,
            AVG(price) as avg_price
        ')->where('user_id', $userId)->first();
    }
}