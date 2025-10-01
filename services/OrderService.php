<?php

class OrderService {
    public static function getSortedOrders($db, $sortBy = 'id', $sortOrder = 'ASC') {
        $fieldMapping = [
            'id' => 'orders.id',
            'title' => 'orders.title',
            'cost' => 'orders.cost',
            'user_name' => 'users.name',
            'created_at' => 'orders.created_at'
        ];
        
        $field = $fieldMapping[$sortBy] ?? 'orders.id';
        return Order::getAllWithUsers($db, $field, $sortOrder);
    }

    public static function validateSortParameters($sortBy, $sortOrder) {
        $allowedSortBy = ['id', 'title', 'cost', 'user_name', 'created_at'];
        $allowedSortOrder = ['ASC', 'DESC'];
        
        if (!in_array($sortBy, $allowedSortBy)) {
            $sortBy = 'id';
        }
        
        if (!in_array(strtoupper($sortOrder), $allowedSortOrder)) {
            $sortOrder = 'ASC';
        }
        
        return [
            'sort_by' => $sortBy,
            'sort_order' => strtoupper($sortOrder)
        ];
    }

    public static function getTotalOrdersValue($db) {
        $sql = "SELECT SUM(cost) as total FROM orders";
        $result = $db->fetchOne($sql);
        return (float)($result['total'] ?? 0);
    }

    public static function getOrdersCount($db) {
        $sql = "SELECT COUNT(*) as count FROM orders";
        $result = $db->fetchOne($sql);
        return (int)($result['count'] ?? 0);
    }
}
?>