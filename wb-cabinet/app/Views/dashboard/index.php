<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Добро пожаловать, <?= $user['first_name'] ?: 'Пользователь' ?>!</h2>
        <p class="text-muted">Обзор вашего магазина на Wildberries</p>
    </div>
</div>

<!-- Статистические карточки -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="fas fa-box fa-2x mb-3"></i>
                <h3><?= $productStats['total_products'] ?? 0 ?></h3>
                <p class="mb-0">Товаров</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="fas fa-ruble-sign fa-2x mb-3"></i>
                <h3><?= number_format($salesStats['total_revenue'] ?? 0, 0, ',', ' ') ?></h3>
                <p class="mb-0">Выручка за месяц</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                <h3><?= $salesStats['total_sales'] ?? 0 ?></h3>
                <p class="mb-0">Продаж за месяц</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card info">
            <div class="card-body text-center">
                <i class="fas fa-star fa-2x mb-3"></i>
                <h3><?= number_format($productStats['avg_rating'] ?? 0, 1) ?></h3>
                <p class="mb-0">Средний рейтинг</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- График продаж -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-line me-2"></i>Динамика продаж (30 дней)</h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Быстрые действия -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt me-2"></i>Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-wb" onclick="syncWbData()">
                        <i class="fas fa-sync me-2"></i>
                        Синхронизировать данные WB
                    </button>
                    <a href="/dashboard/products" class="btn btn-outline-primary">
                        <i class="fas fa-box me-2"></i>
                        Управление товарами
                    </a>
                    <a href="/dashboard/sales" class="btn btn-outline-success">
                        <i class="fas fa-chart-bar me-2"></i>
                        Отчеты по продажам
                    </a>
                    <a href="/dashboard/settings" class="btn btn-outline-secondary">
                        <i class="fas fa-cog me-2"></i>
                        Настройки API
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Последние продажи -->
<?php if (!empty($dailySales)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-history me-2"></i>Последние продажи</h5>
                <a href="/dashboard/sales" class="btn btn-sm btn-outline-primary">Все продажи</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Дата</th>
                                <th>Количество продаж</th>
                                <th>Выручка</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($dailySales, -7) as $sale): ?>
                            <tr>
                                <td><?= date('d.m.Y', strtotime($sale['sale_date'])) ?></td>
                                <td><?= $sale['sales_count'] ?></td>
                                <td><?= number_format($sale['revenue'], 0, ',', ' ') ?> ₽</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Loading indicator -->
<div class="loading">
    <div class="spinner-border spinner-border-wb" role="status">
        <span class="visually-hidden">Загрузка...</span>
    </div>
    <p class="mt-2">Синхронизация данных с Wildberries...</p>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// График продаж
const salesData = <?= json_encode($dailySales ?? []) ?>;
const ctx = document.getElementById('salesChart').getContext('2d');

const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: salesData.map(item => {
            const date = new Date(item.sale_date);
            return date.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit' });
        }),
        datasets: [{
            label: 'Выручка',
            data: salesData.map(item => item.revenue),
            borderColor: '#8B5CF6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
                    }
                }
            }
        },
        elements: {
            point: {
                radius: 4,
                hoverRadius: 6
            }
        }
    }
});

// Синхронизация данных WB
function syncWbData() {
    showLoading();
    
    $.ajax({
        url: '/api/sync-wb-data',
        method: 'POST',
        success: function(response) {
            hideLoading();
            if (response.success) {
                location.reload();
            } else {
                alert('Ошибка синхронизации: ' + response.message);
            }
        },
        error: function() {
            hideLoading();
            alert('Ошибка соединения с сервером');
        }
    });
}
</script>
<?= $this->endSection() ?>