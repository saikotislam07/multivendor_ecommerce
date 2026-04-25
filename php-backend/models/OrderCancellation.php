<?php
/**
 * ============================================================
 * FILE: OrderCancellation.php (Model)
 * PURPOSE: Order Cancellation Requests Management
 * ============================================================
 * 
 * Handles buyer-initiated cancellation requests stored in
 * the 'order_cancellations' table. Sellers can approve or
 * reject these requests with a note.
 * 
 * METHODS:
 * - request()  : Buyer submits cancellation with a note
 * - bySeller() : Fetch all pending cancellation requests for a seller
 * - respond()  : Seller approves/rejects with a seller_note
 */
require_once __DIR__ . '/../config/database.php';

class OrderCancellation {
    private $db;

    public function __construct() {
        $this->db = getPDO();
    }

    // SUBMIT NEW BUYER CANCELLATION REQUEST
    public function request($orderId, $note) {
        $stmt = $this->db->prepare(
            "INSERT INTO order_cancellations (order_id, buyer_note)
             VALUES (?, ?)"
        );
        return $stmt->execute([$orderId, $note]);
    }

    // FETCH ALL PENDING REQUESTS FOR A SPECIFIC SELLER
    public function bySeller($sellerId) {
        $stmt = $this->db->prepare(
            "SELECT oc.*, o.product_id, o.status
             FROM order_cancellations oc
             JOIN orders o ON o.id = oc.order_id
             WHERE o.seller_id = ? AND oc.status = 'requested'"
        );
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll();
    }

    // RESPOND TO REQUEST AS SELLER (APPROVE/REJECT)
    public function respond($id, $status, $note) {
        $stmt = $this->db->prepare(
            "UPDATE order_cancellations
             SET status=?, seller_note=?
             WHERE id=?"
        );
        return $stmt->execute([$status, $note, $id]);
    }
}
