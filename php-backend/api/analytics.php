<?php
/**
 * ============================================================
 * FILE: api/analytics.php
 * PURPOSE: Analytics API — Admin Dashboard Data Endpoints
 * ============================================================
 * 
 * GET-only endpoint using ?action= to return different analytics:
 * - most-sold       : Top-selling products
 * - most-viewed     : Most viewed products
 * - most-searched   : Popular search terms
 * - conversion-rate : Guest-to-buyer conversion %
 * - sales-stats     : Revenue, order count (optional date range)
 * - monthly-sales   : Monthly breakdown by year
 * - category-stock  : Stock levels per category
 * - seller-stats    : Individual seller performance
 * - dashboard       : Combined payload for admin analytics page
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Analytics.php';

$database = new Database();
$db = $database->getConnection();
$analytics = new Analytics($db);

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'most-sold':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $stmt = $analytics->getMostSoldProducts($limit);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($products);
        break;

    case 'most-viewed':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $stmt = $analytics->getMostViewedProducts($limit);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($products);
        break;

    case 'most-searched':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $stmt = $analytics->getMostSearchedTerms($limit);
        $terms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($terms);
        break;

    case 'conversion-rate':
        $result = $analytics->getConversionRate();
        
        http_response_code(200);
        echo json_encode($result);
        break;

    case 'sales-stats':
        $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
        $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;
        $result = $analytics->getSalesStats($start_date, $end_date);
        
        http_response_code(200);
        echo json_encode($result);
        break;

    case 'monthly-sales':
        $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
        $stmt = $analytics->getMonthlySales($year);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($data);
        break;
    case 'category-stock':
        $stmt = $analytics->getCategoryWiseStock();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode($data);
        break;

    case 'seller-stats':
        if(!empty($_GET['seller_id'])) {
            $result = $analytics->getSellerStats($_GET['seller_id']);
            
            http_response_code(200);
            echo json_encode($result);
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Seller ID required."));
        }
        break;

    case 'dashboard':
        // COMPILE COMPREHENSIVE DASHBOARD METRICS
        $most_sold = $analytics->getMostSoldProducts(5)->fetchAll(PDO::FETCH_ASSOC);
        $most_viewed = $analytics->getMostViewedProducts(5)->fetchAll(PDO::FETCH_ASSOC);
        $most_searched = $analytics->getMostSearchedTerms(5)->fetchAll(PDO::FETCH_ASSOC);
        $conversion = $analytics->getConversionRate();
        $sales_stats = $analytics->getSalesStats();
        $monthly_sales = $analytics->getMonthlySales()->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode(array(
            "most_sold_products" => $most_sold,
            "most_viewed_products" => $most_viewed,
            "most_searched_terms" => $most_searched,
            "conversion_rate" => $conversion,
            "sales_statistics" => $sales_stats,
            "monthly_sales" => $monthly_sales
        ));
        break;

    default:
        http_response_code(400);
        echo json_encode(array("message" => "Invalid action."));
        break;
}
?>
