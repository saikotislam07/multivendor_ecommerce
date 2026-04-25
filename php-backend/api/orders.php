<?php
/**
 * ============================================================
 * FILE: api/orders.php
 * PURPOSE: Orders API — Create, List, and Update Order Status
 * ============================================================
 * 
 * Core order management endpoint. Supports:
 * 
 * GET:  List orders — filtered by ?buyer_id=, ?seller_id=, or all (admin)
 *       Supports pagination via ?page= & ?limit=
 * POST: Create new order from cart (COD flow creates immediately,
 *       Card flow stores payload in session for Stripe processing)
 *       Includes stock validation before order creation.
 *       Creates a ParentOrder first, then child Orders per cart item.
 * PUT:  Update order status:
 *       - Buyer: can mark 'shipped' orders as 'delivered'
 *       - Admin/Seller: confirm, cancel (with note), or ship orders
 *       - Shipping auto-reduces stock via Product::incrementSales()
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../models/Order.php';
require_once '../models/Product.php';
require_once '../models/ParentOrder.php';

session_start();

$db = (new Database())->getConnection();
$order = new Order($db);
$product = new Product($db);
$parentOrder = new ParentOrder($db);

$method = $_SERVER['REQUEST_METHOD'];

// GET → LIST ORDERS (ADMIN / SELLER / BUYER)
if ($method === 'GET') {

    if (isset($_GET['buyer_id'])) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        if ($page !== null) {
            $stmt = $order->getByBuyer($_GET['buyer_id'], $page, $limit);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $total = $order->countByBuyer($_GET['buyer_id']);
            echo json_encode([
                "orders" => $orders,
                "total" => $total,
                "page" => $page,
                "pages" => ceil($total / $limit)
            ]);
        } else {
            $stmt = $order->getByBuyer($_GET['buyer_id'], 1, 1000);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        exit;
    }

    if (isset($_GET['seller_id'])) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

        if ($page !== null) {
            $orders = $order->getBySeller($_GET['seller_id'], $page, $limit);
            $total = $order->countBySeller($_GET['seller_id']);
            echo json_encode([
                "orders" => $orders,
                "total" => $total,
                "page" => $page,
                "pages" => ceil($total / $limit)
            ]);
        } else {
            echo json_encode($order->getBySeller($_GET['seller_id'], 1, 1000));
        }
        exit;
    }

    // ADMIN: all orders
    $statusFil = isset($_GET['status']) ? $_GET['status'] : null;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : null;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

    if ($page !== null) {
        $stmt = $order->readAll($statusFil, $page, $limit);
        $ordersList = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $order->countAll($statusFil);
        
        echo json_encode([
            "orders" => $ordersList,
            "total" => $total,
            "page" => $page,
            "pages" => ceil($total / $limit)
        ]);
    } else {
        $stmt = $order->readAll($statusFil, 1, 1000); // Fetch a large amount if no page specified for compatibility
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    exit;
}


// POST → CREATE ORDER FOR BUYER (COD OR CARD PAYLOAD)
if ($method === 'POST') {

    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);

    // 🔍 DEBUG (DO NOT REMOVE NOW)
    if (!$data) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON received',
            'raw_input' => $rawInput
        ]);
        exit;
    }

    if (
        empty($data['buyer_id']) ||
        empty($data['cart']) ||
        !is_array($data['cart'])
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid order payload",
            "received" => $data
        ]);
        exit;
    }
    
    if (($data['payment_method'] ?? 'cod') === 'card') {

        $_SESSION['order_payload'] = $data;

        $total = 0;
        foreach ($data['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $_SESSION['total_amount'] = $total;

        echo json_encode([
            'success' => true,
            'message' => 'Proceed to card payment'
        ]);
        exit;
    }

    // COD → CREATE ORDER AND CHILD ORDERS IMMEDIATELY

    $buyerId = (int)$data['buyer_id'];

    // 🛡️ STOCK VALIDATION
    foreach ($data['cart'] as $item) {
        $product->id = (int)$item['product_id'];
        $pData = $product->readOne();
        if (!$pData) {
            echo json_encode(["success" => false, "message" => "Product ID " . $item['product_id'] . " not found"]);
            exit;
        }
        if ($pData['stock'] < $item['quantity']) {
            echo json_encode([
                "success" => false, 
                "message" => "Insufficient stock for product: " . $pData['title'] . ". Available: " . $pData['stock']
            ]);
            exit;
        }
    }

    $grandTotal = 0;
    foreach ($data['cart'] as $item) {
        $grandTotal += $item['price'] * $item['quantity'];
    }

    $parentOrderId = $parentOrder->create([
        'buyer_id' => $buyerId,
        'grand_total' => $grandTotal,
        'status' => 'pending'
    ]);

    if (!$parentOrderId) {
        echo json_encode([
            "success" => false,
            "message" => "Parent order creation failed"
        ]);
        exit;
    }

    foreach ($data['cart'] as $item) {

        $order->parent_order_id = $parentOrderId;
        $order->buyer_id = $buyerId;
        $order->seller_id = $item['seller_id'];
        $order->product_id = $item['product_id'];
        $order->quantity = $item['quantity'];
        $order->total = $item['price'] * $item['quantity'];
        $order->payment_method = 'cod';
        $order->shipping_address = $data['shipping_address'] ?? '';
        $order->status = 'pending';

        if (!$order->create()) {
            echo json_encode([
                "success" => false,
                "message" => "Order insert failed",
                "item" => $item
            ]);
            exit;
        }
    }

    echo json_encode([
        "success" => true,
        "parent_order_id" => $parentOrderId
    ]);
    exit;
}

// PUT → UPDATE ORDER STATUS (CONFIRM / REJECT / DELIVERED)
if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['id']) || empty($data['status'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Order ID and status are required"
        ]);
        exit;
    }

    $orderId = (int)$data['id'];
    $status = trim($data['status']);
    $note = $data['note'] ?? null;

    // BUYER MARKING ORDER AS DELIVERED
    if ($_SESSION['user']['role'] === 'buyer' && $status === 'delivered') {
        $orderData = $order->getById($orderId); // fetch order from DB
        if (!$orderData) {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
            exit;
        }
        if ($orderData['buyer_id'] != $_SESSION['user']['id']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        if ($orderData['status'] !== 'shipped') {
            echo json_encode(['success' => false, 'message' => 'Order not shipped yet']);
            exit;
        }

        $order->id = $orderId;
        if ($order->updateStatus(['status' => 'delivered'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Order marked as delivered'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update status'
            ]);
        }
        exit;
    }

        // ADMIN/SELLER STATUS UPDATE WITH OPTIONAL NOTE
        $updateData = ['status' => $status];
        if ($note && $status === 'cancelled') {
            $updateData['note'] = $note;
        }

        // Fetch order before updating
        $orderData = $order->getById($orderId);
        if (!$orderData) {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
            exit;
        }

        // 🔥 REDUCE STOCK ONLY WHEN MOVING TO "shipped"
        if ($status === 'shipped' && $orderData['status'] !== 'shipped') {
            require_once '../models/Product.php';
            $productModel = new Product($db);
            $productModel->id = $orderData['product_id'];

            // Reduce stock + increase sales
            $productModel->incrementSales($orderData['quantity']);
        }

        $order->id = $orderId;
        if ($order->updateStatus($updateData)) {
            echo json_encode([
                "success" => true,
                "message" => "Order status updated successfully"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Failed to update order status"
            ]);
        }
        exit;

}


// METHOD NOT ALLOWED FALLBACK
http_response_code(405);
echo json_encode(["message" => "Method not allowed"]);
