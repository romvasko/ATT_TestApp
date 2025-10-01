<?php
// Настройка ошибок для разработки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Загрузка конфигурации и классов
require_once 'config.php';
require_once 'includes/database.php';
require_once 'models/User.php';
require_once 'models/Order.php';
require_once 'services/OrderService.php';
require_once 'utils/helpers.php';

try {
    // Инициализация базы данных
    $db = new Database();
    
    // Получение параметров сортировки
    $sortBy = $_GET['sort_by'] ?? 'id';
    $sortOrder = $_GET['sort_order'] ?? 'ASC';
    
    // Валидация параметров
    $validatedParams = OrderService::validateSortParameters($sortBy, $sortOrder);
    
    // Получение заказов
    $orders = OrderService::getSortedOrders($db, $validatedParams['sort_by'], $validatedParams['sort_order']);
    
    // Получение статистики
    $stats = [
        'total_orders' => OrderService::getOrdersCount($db),
        'total_value' => OrderService::getTotalOrdersValue($db)
    ];
    
} catch (Exception $e) {
    $error = "Ошибка загрузки данных: " . $e->getMessage();
    error_log($error);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы пользователей</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Заказы пользователей</h1>
            
            <?php if (isset($stats)): ?>
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-label">Всего заказов:</span>
                    <span class="stat-value"><?= $stats['total_orders'] ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Общая стоимость:</span>
                    <span class="stat-value"><?= number_format($stats['total_value'], 2, '.', ' ') ?> ₽</span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="filter-section">
                <input type="text" 
                       id="userFilter" 
                       class="filter-input" 
                       placeholder="🔍 Фильтр по имени пользователя..."
                       aria-label="Фильтр по имени пользователя">
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php elseif (isset($orders)): ?>
            <div class="orders-table">
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th onclick="window.location.href='<?= getSortUrl('id', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>'">
                                <div class="sortable">
                                    ID <?= getSortIcon('id', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>
                                </div>
                            </th>
                            <th onclick="window.location.href='<?= getSortUrl('title', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>'">
                                <div class="sortable">
                                    Название заказа <?= getSortIcon('title', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>
                                </div>
                            </th>
                            <th class="desktop-only" onclick="window.location.href='<?= getSortUrl('cost', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>'">
                                <div class="sortable">
                                    Стоимость <?= getSortIcon('cost', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>
                                </div>
                            </th>
                            <th onclick="window.location.href='<?= getSortUrl('user_name', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>'">
                                <div class="sortable">
                                    Пользователь <?= getSortIcon('user_name', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>
                                </div>
                            </th>
                            <th class="desktop-only" onclick="window.location.href='<?= getSortUrl('created_at', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>'">
                                <div class="sortable">
                                    Дата создания <?= getSortIcon('created_at', $validatedParams['sort_by'], $validatedParams['sort_order']) ?>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="5" class="no-results">
                                    <div>📭 Заказы не найдены</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                            <tr data-user-name="<?= htmlspecialchars(strtolower($order->user_name)) ?>">
                                <td><?= $order->id ?></td>
                                <td>
                                    <span class="order-title"><?= htmlspecialchars($order->title) ?></span>
                                    <div class="mobile-cost"><?= $order->getFormattedCost() ?></div>
                                </td>
                                <td class="desktop-only cost"><?= $order->getFormattedCost() ?></td>
                                <td><?= htmlspecialchars($order->user_name) ?></td>
                                <td class="desktop-only"><?= formatDate($order->created_at) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>