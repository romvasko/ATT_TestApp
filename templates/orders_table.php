<div class="orders-table">
    <table id="ordersTable">
        <thead>
            <tr>
                <th onclick="window.location.href='<?= Helpers::getSortUrl('id', $sortParams['sort_by'], $sortParams['sort_order']) ?>'">
                    <div class="sortable">
                        ID <?= Helpers::getSortIcon('id', $sortParams['sort_by'], $sortParams['sort_order']) ?>
                    </div>
                </th>
                <th onclick="window.location.href='<?= Helpers::getSortUrl('title', $sortParams['sort_by'], $sortParams['sort_order']) ?>'">
                    <div class="sortable">
                        Название заказа <?= Helpers::getSortIcon('title', $sortParams['sort_by'], $sortParams['sort_order']) ?>
                    </div>
                </th>
                <th class="desktop-only" onclick="window.location.href='<?= Helpers::getSortUrl('cost', $sortParams['sort_by'], $sortParams['sort_order']) ?>'">
                    <div class="sortable">
                        Стоимость <?= Helpers::getSortIcon('cost', $sortParams['sort_by'], $sortParams['sort_order']) ?>
                    </div>
                </th>
                <th onclick="window.location.href='<?= Helpers::getSortUrl('user_name', $sortParams['sort_by'], $sortParams['sort_order']) ?>'">
                    <div class="sortable">
                        Пользователь <?= Helpers::getSortIcon('user_name', $sortParams['sort_by'], $sortParams['sort_order']) ?>
                    </div>
                </th>
                <th class="desktop-only" onclick="window.location.href='<?= Helpers::getSortUrl('created_at', $sortParams['sort_by'], $sortParams['sort_order']) ?>'">
                    <div class="sortable">
                        Дата создания <?= Helpers::getSortIcon('created_at', $sortParams['sort_by'], $sortParams['sort_order']) ?>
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
                <tr data-user-name="<?= strtolower($order->user_name) ?>">
                    <td><?= $order->id ?></td>
                    <td>
                        <span class="order-title"><?= $order->title ?></span>
                        <div class="mobile-cost"><?= $order->getFormattedCost() ?></div>
                    </td>
                    <td class="desktop-only cost"><?= $order->getFormattedCost() ?></td>
                    <td><?= $order->user_name ?></td>
                    <td class="desktop-only"><?= Helpers::formatDate($order->created_at) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>