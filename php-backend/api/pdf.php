<?php
/**
 * ============================================================
 * FILE: api/pdf.php
 * PURPOSE: PDF Generation API — Invoices & Reports
 * ============================================================
 * 
 * Generates downloadable PDF documents via ?type= parameter:
 * - invoice       : Order invoice (requires ?order_id=)
 * - analytics     : Full analytics report with sales, views, searches
 * - seller-report : Seller performance summary (requires ?seller_id=)
 * 
 * Uses the PDFGenerator utility class in /utils/.
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/pdf");

include_once '../config/database.php';
include_once '../models/Order.php';
include_once '../models/Analytics.php';
include_once '../utils/PDFGenerator.php';

$database = new Database();
$db = $database->getConnection();

$type = isset($_GET['type']) ? $_GET['type'] : '';

switch($type) {
    case 'invoice':
        // GENERATE PDF INVOICE FOR A GIVEN ORDER ID
        if(!empty($_GET['order_id'])) {
            $order = new Order($db);
            $order->id = $_GET['order_id'];
            $order_data = $order->readOne();
            
            if($order_data) {
                PDFGenerator::generateInvoice($order_data);
            } else {
                http_response_code(404);
                echo "Order not found.";
            }
        } else {
            http_response_code(400);
            echo "Order ID required.";
        }
        break;

    case 'analytics':
        // GENERATE GLOBAL ANALYTICS REPORT PDF
        $analytics = new Analytics($db);
        
        $data = array(
            "most_sold_products" => $analytics->getMostSoldProducts(10)->fetchAll(PDO::FETCH_ASSOC),
            "most_viewed_products" => $analytics->getMostViewedProducts(10)->fetchAll(PDO::FETCH_ASSOC),
            "most_searched_terms" => $analytics->getMostSearchedTerms(10)->fetchAll(PDO::FETCH_ASSOC),
            "conversion_rate" => $analytics->getConversionRate(),
            "sales_statistics" => $analytics->getSalesStats()
        );
        
        PDFGenerator::generateAnalyticsReport($data);
        break;

    case 'seller-report':
        // GENERATE PERFORMANCE REPORT PDF FOR SPECIFIC SELLER
        if(!empty($_GET['seller_id'])) {
            $analytics = new Analytics($db);
            $data = $analytics->getSellerStats($_GET['seller_id']);
            
            PDFGenerator::generateSellerReport($data);
        } else {
            http_response_code(400);
            echo "Seller ID required.";
        }
        break;

    default:
        http_response_code(400);
        echo "Invalid PDF type.";
        break;
}
?>
