<div class="header">
    <h1>📦 Заказы пользователей</h1>
    
    <div class="stats">
        <div class="stat-item">
            <span class="stat-label">Всего заказов:</span>
            <span class="stat-value"><?= OrderService::getOrdersCount() ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Общая стоимость:</span>
            <span class="stat-value"><?= number_format(OrderService::getTotalOrdersValue(), 2, '.', ' ') ?> ₽</span>
        </div>
    </div>
    
    <div class="filter-section">
        <input type="text" 
               id="userFilter" 
               class="filter-input" 
               placeholder="🔍 Фильтр по имени пользователя..."
               aria-label="Фильтр по имени пользователя">
    </div>
</div>