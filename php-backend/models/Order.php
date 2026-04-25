<?php
/**
 * ============================================================
 * FILE: Order.php (Model)
 * PURPOSE: Order Data Model — Order Lifecycle Management
 * ============================================================
 * 
 * Handles all database operations for the 'orders' table.
 * Each order is a child record linked to a parent_order via parent_order_id.
 * 
 * KEY FEATURES:
 * - create()        : Insert a new order (called per cart item)
 * - getById()       : Fetch single order by ID
 * - getByBuyer()    : Paginated orders for a buyer
 * - getBySeller()   : Paginated orders for a seller
 * - getAll()        : All orders (legacy, non-paginated)
 * - readAll()       : Admin paginated order listing with status filter
 * - countByBuyer()  : Total order count for buyer pagination
 * - countBySeller() : Total order count for seller pagination
 * - countAll()      : Total order count for admin pagination
 * - updateStatus()  : Update order status and optional cancellation note
 * 
 * ORDER STATUSES: pending → confirmed → shipped → delivered (or cancelled)
 */
class Order {
    private $conn;
    private $table = 'orders';

    public $parent_order_id;
    public $buyer_id;
    public $seller_id;
    public $product_id;
    public $quantity;
    public $total;
    public $payment_method;
    public $shipping_address;
    public $status;
    public int $id;

    public function __construct($db) {
        $this->conn = $db;
    }
    public function getById($id) {
    $stmt = $this->conn->prepare("
        SELECT * FROM {$this->table} WHERE id = :id LIMIT 1
    ");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE ORDER VIA SQL INSERT
    public function create() {
        try {
            $sql = "INSERT INTO {$this->table}
            (parent_order_id, buyer_id, seller_id, product_id, quantity, total, payment_method, shipping_address, status)
            VALUES (:parent_order_id, :buyer_id, :seller_id, :product_id, :quantity, :total, :payment_method, :shipping_address, :status)";

            $stmt = $this->conn->prepare($sql);

            if ($stmt->execute([
            ':parent_order_id' => $this->parent_order_id,
            ':buyer_id' => $this->buyer_id,
            ':seller_id' => $this->seller_id,
            ':product_id' => $this->product_id,
            ':quantity' => $this->quantity,
            ':total' => $this->total,
            ':payment_method' => $this->payment_method,
            ':shipping_address' => $this->shipping_address,
            ':status' => $this->status
            ])) {
            return $this->conn->lastInsertId();
            }
            return false;

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                "message" => "Order creation exception",
                "exception" => $e->getMessage()
            ]);
            return false;
        }
    }


    public function getByBuyer($buyer_id, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $query = "
            SELECT 
                o.*,
                p.title AS product_name,
                p.image AS product_image,
                u.name AS seller_name
            FROM orders o
            LEFT JOIN products p ON o.product_id = p.id
            LEFT JOIN users u ON o.seller_id = u.id
            WHERE o.buyer_id = :buyer_id
            ORDER BY o.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':buyer_id', $buyer_id);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function countByBuyer($buyer_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE buyer_id = :buyer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':buyer_id', $buyer_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'];
    }

    public function getBySeller($sellerId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $stmt = $this->conn->prepare("
            SELECT o.*, p.title AS product_name
            FROM {$this->table} o 
            LEFT JOIN products p ON p.id = o.product_id 
            WHERE o.seller_id = :sellerId 
            ORDER BY o.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindParam(':sellerId', $sellerId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countBySeller($seller_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE seller_id = :seller_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':seller_id', $seller_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'];
    }

    // FETCH ALL ORDERS (LEGACY UNPAGINATED FETCH)
    public function getAll() {
        try {
            $sql = "
                SELECT 
                    o.id,
                    o.parent_order_id,
                    o.buyer_id,
                    o.seller_id,
                    o.product_id,
                    o.quantity,
                    o.total,
                    o.payment_method,
                    o.shipping_address,
                    o.status,
                    o.created_at,
                    p.name AS product_name
                FROM {$this->table} o
                LEFT JOIN products p ON p.id = o.product_id
                ORDER BY o.created_at DESC
            ";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                "message" => "Failed to fetch orders",
                "exception" => $e->getMessage()
            ]);
            return [];
        }
    }
    // ADMIN: READ ALL ORDERS WITH PAGINATION AND OPTIONAL STATUS FILTER
    public function readAll($status = null, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        
        $query = "
            SELECT
               o.id,
                o.parent_order_id,
                o.buyer_id,
                o.seller_id,
                o.product_id,
                o.quantity,
                o.total,
                o.payment_method,
                o.shipping_address,
                o.status,
                o.created_at,
                o.updated_at,

                p.title AS product_name,

                buyer.name AS buyer_name,
                seller.name AS seller_name

            FROM orders o
            LEFT JOIN products p ON o.product_id = p.id
            LEFT JOIN users buyer ON o.buyer_id = buyer.id
            LEFT JOIN users seller ON o.seller_id = seller.id
            WHERE 1=1
        ";
        
        if ($status) {
            $query .= " AND o.status = :status ";
        }

        $query .= " ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset ";

        $stmt = $this->conn->prepare($query);
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    // ADMIN: COUNT ALL ORDERS BY STATUS FOR PAGINATION
    public function countAll($status = null) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        if ($status) {
            $query .= " AND status = :status";
        }

        $stmt = $this->conn->prepare($query);
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'];
    }

    public function updateStatus($data) {
        $fields = [];
        $params = [];

        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }
        if (isset($data['note'])) {
            $fields[] = "cancellation_note = :note";
            $params[':note'] = $data['note'];
        }

        if (empty($fields)) return false;

        $sql = "UPDATE {$this->table} SET " . implode(", ", $fields) . " WHERE id = :id";
        $params[':id'] = $this->id;

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

}
