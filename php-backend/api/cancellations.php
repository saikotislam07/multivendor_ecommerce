<?php
/**
 * ============================================================
 * FILE: api/cancellations.php
 * PURPOSE: Order Cancellation API — Request & Respond
 * ============================================================
 * 
 * POST: Buyer submits cancellation request (order_id + note)
 * GET:  Seller fetches pending cancellations (?seller_id=)
 * PUT:  Seller responds — approve or reject (id + status + note)
 */
require_once '../models/OrderCancellation.php';

header('Content-Type: application/json');

$c = new OrderCancellation();
$method = $_SERVER['REQUEST_METHOD'];
$data = $_POST ?: json_decode(file_get_contents('php://input'), true);

// SUBMIT A CANCELLATION REQUEST (BUYER)
if ($method === 'POST') {
    $c->request($data['order_id'], $data['note']);
    echo json_encode(['success' => true]);
    exit;
}

// FETCH ALL CANCELLATION REQUESTS FOR A SELLER
if ($method === 'GET' && isset($_GET['seller_id'])) {
    echo json_encode($c->bySeller($_GET['seller_id']));
    exit;
}

// RESPOND TO A CANCELLATION REQUEST (SELLER)
if ($method === 'PUT') {
    $c->respond($data['id'], $data['status'], $data['note']);
    echo json_encode(['success' => true]);
    exit;
}

// FALLBACK FOR UNSUPPORTED METHODS
http_response_code(400);
