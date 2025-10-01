<?php

class Order {
    public $id;
    public $title;
    public $cost;
    public $user_id;
    public $user_name;
    public $status;
    public $created_at;

    public function __construct($data) {
        $this->id = (int)$data['id'];
        $this->title = htmlspecialchars($data['title'] ?? '');
        $this->cost = (float)$data['cost'];
        $this->user_id = (int)$data['user_id'];
        $this->user_name = htmlspecialchars($data['user_name'] ?? '');
        $this->status = $data['status'] ?? 'pending';
        $this->created_at = $data['created_at'] ?? null;
    }

    public static function getAllWithUsers($db, $sortField = 'orders.id', $sortOrder = 'ASC') {
        $allowedFields = ['orders.id', 'orders.title', 'orders.cost', 'users.name', 'orders.created_at'];
        $allowedOrders = ['ASC', 'DESC'];
        
        $field = in_array($sortField, $allowedFields) ? $sortField : 'orders.id';
        $order = in_array(strtoupper($sortOrder), $allowedOrders) ? strtoupper($sortOrder) : 'ASC';

        $sql = "SELECT orders.*, users.name as user_name 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                ORDER BY {$field} {$order}";

        $rows = $db->fetchAll($sql);
        
        $orders = [];
        foreach ($rows as $row) {
            $orders[] = new Order($row);
        }
        return $orders;
    }

    public function getFormattedCost() {
        return number_format($this->cost, 2, '.', ' ') . ' ₽';
    }

    public function getShortTitle($length = 50) {
        if (strlen($this->title) <= $length) {
            return $this->title;
        }
        return substr($this->title, 0, $length) . '...';
    }
}
?>