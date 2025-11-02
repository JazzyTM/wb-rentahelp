<?php

namespace App\Models;

use CodeIgniter\Model;

class WbSaleModel extends Model
{
    protected $table = 'wb_sales';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id', 'wb_id', 'article', 'sale_date', 
        'quantity', 'price', 'commission', 'profit'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    public function getSalesByUser($userId, $dateFrom = null, $dateTo = null)
    {
        $builder = $this->where('user_id', $userId);
        
        if ($dateFrom) {
            $builder->where('sale_date >=', $dateFrom);
        }
        
        if ($dateTo) {
            $builder->where('sale_date <=', $dateTo);
        }
        
        return $builder->orderBy('sale_date', 'DESC')->findAll();
    }

    public function getSalesStats($userId, $dateFrom = null, $dateTo = null)
    {
        $builder = $this->select('
            COUNT(*) as total_sales,
            SUM(quantity) as total_quantity,
            SUM(price * quantity) as total_revenue,
            SUM(profit) as total_profit,
            AVG(price) as avg_price
        ')->where('user_id', $userId);
        
        if ($dateFrom) {
            $builder->where('sale_date >=', $dateFrom);
        }
        
        if ($dateTo) {
            $builder->where('sale_date <=', $dateTo);
        }
        
        return $builder->first();
    }

    public function getDailySales($userId, $days = 30)
    {
        return $this->select('
            sale_date,
            COUNT(*) as sales_count,
            SUM(quantity) as quantity,
            SUM(price * quantity) as revenue
        ')
        ->where('user_id', $userId)
        ->where('sale_date >=', date('Y-m-d', strtotime("-{$days} days")))
        ->groupBy('sale_date')
        ->orderBy('sale_date', 'ASC')
        ->findAll();
    }
}