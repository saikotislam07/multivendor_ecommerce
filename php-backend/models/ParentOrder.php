<?php
/**
 * ============================================================
 * FILE: ParentOrder.php (Model)
 * PURPOSE: Parent Order — Groups Multiple Child Orders
 * ============================================================
 * 
 * When a buyer checks out a cart with items from multiple sellers,
 * one ParentOrder is created first (with the grand_total), then
 * individual child Order records are created per seller/product.
 * This allows tracking the overall purchase while splitting
 * fulfillment across sellers.
 * 
 * TABLE: parent_orders
 * METHODS: create() — inserts and returns the new parent_order_id
 */
class ParentOrder {
    private $conn;
    private $table = 'parent_orders';

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE PARENT ORDER RECORD FOR MULTI-SELLER CART CHECKOUT
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (buyer_id, grand_total, status) 
                    VALUES (:buyer_id, :grand_total, :status)";
            
            $stmt = $this->conn->prepare($sql);

            if ($stmt->execute([
                ':buyer_id' => $data['buyer_id'],
                ':grand_total' => $data['grand_total'],
                ':status' => $data['status']
            ])) {
                return $this->conn->lastInsertId();
            } else {
                $errorInfo = $stmt->errorInfo();
                echo json_encode([
                    "message" => "Parent order creation failed",
                    "sql_error" => $errorInfo
                ]);
                return false;
            }
        } catch (PDOException $e) {
            echo json_encode([
                "message" => "Parent order creation exception",
                "exception" => $e->getMessage()
            ]);
            return false;
        }
    }
}
