<?php
/**
 * ============================================================
 * FILE: Analytics.php (Model)
 * PURPOSE: Analytics Data Model — Platform Intelligence
 * ============================================================
 * 
 * Provides data aggregation queries for the admin analytics
 * dashboard. Tracks product performance, search behavior,
 * sales statistics, and conversion metrics.
 * 
 * KEY METHODS:
 * - getMostSoldProducts()    : Top products by sales count
 * - getMostViewedProducts()  : Top products by view count
 * - trackSearch()            : Log search terms to search_analytics table
 * - getMostSearchedTerms()   : Popular search queries
 * - getConversionRate()      : Guest-to-buyer conversion percentage
 * - getSalesStats()          : Revenue, order count, avg order value
 * - getMonthlySales()        : Monthly breakdown for charts
 * - getSellerStats()         : Per-seller performance metrics
 * - getCategoryWiseStock()   : Stock levels grouped by category
 */
class Analytics {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // FETCH MOST SOLD PRODUCTS (TOP PERFORMERS)
    public function getMostSoldProducts($limit = 10) {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.status = 'published'
                  ORDER BY p.sales DESC
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // FETCH MOST VIEWED PRODUCTS (HIGH TRAFFIC)
    public function getMostViewedProducts($limit = 10) {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.status = 'published'
                  ORDER BY p.views DESC
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // LOG SEARCH TERM FOR ANALYTICS
    public function trackSearch($search_term, $results_count, $user_id = null) {
        $query = "INSERT INTO search_analytics (search_term, results_count, user_id)
                  VALUES (:search_term, :results_count, :user_id)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":search_term", $search_term);
        $stmt->bindParam(":results_count", $results_count);
        $stmt->bindParam(":user_id", $user_id);

        return $stmt->execute();
    }

    // FETCH POPULAR SEARCH QUERIES
    public function getMostSearchedTerms($limit = 10) {
        $query = "SELECT search_term, COUNT(*) as search_count, AVG(results_count) as avg_results
                  FROM search_analytics
                  GROUP BY search_term
                  ORDER BY search_count DESC
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // CALCULATE GUEST-TO-BUYER CONVERSION METRIC
    public function getConversionRate() {
        $query = "SELECT 
                    COUNT(*) as total_sessions,
                    SUM(CASE WHEN converted = 1 THEN 1 ELSE 0 END) as conversions,
                    (SUM(CASE WHEN converted = 1 THEN 1 ELSE 0 END) / COUNT(*) * 100) as conversion_rate
                  FROM conversion_tracking";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // LOG NEW GUEST SESSION
    public function trackSession($session_id) {
        $query = "INSERT INTO conversion_tracking (session_id) VALUES (:session_id)
                  ON DUPLICATE KEY UPDATE session_id = session_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":session_id", $session_id);
        return $stmt->execute();
    }

    // FLAG SESSION AS SUCCESSFULLY CONVERTED
    public function markConversion($session_id, $user_id) {
        $query = "UPDATE conversion_tracking 
                  SET converted = 1, user_id = :user_id, converted_at = NOW()
                  WHERE session_id = :session_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":session_id", $session_id);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // FETCH AGGREGATE REVENUE AND ORDER METRICS
    public function getSalesStats($start_date = null, $end_date = null) {
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total) as total_revenue,
                    AVG(total) as average_order_value,
                    SUM(quantity) as total_items_sold
                  FROM orders
                  WHERE status IN ('confirmed', 'shipped')";

        if($start_date && $end_date) {
            $query .= " AND created_at BETWEEN :start_date AND :end_date";
        }

        $stmt = $this->conn->prepare($query);

        if($start_date && $end_date) {
            $stmt->bindParam(":start_date", $start_date);
            $stmt->bindParam(":end_date", $end_date);
        }

        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // FETCH MONTHLY SALES BREAKDOWN FOR CHARTS
    public function getMonthlySales($year = null) {
        if(!$year) {
            $year = date('Y');
        }

        $query = "SELECT 
                    MONTH(created_at) as month,
                    COUNT(*) as order_count,
                    SUM(total) as revenue,
                    SUM(quantity) as items_sold
                  FROM orders
                  WHERE YEAR(created_at) = :year AND status IN ('confirmed', 'shipped')
                  GROUP BY MONTH(created_at)
                  ORDER BY month ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        return $stmt;
    }

    // FETCH PERFORMANCE METRICS FOR A SPECIFIC SELLER
    public function getSellerStats($seller_id) {
        $query = "SELECT 
                    COUNT(DISTINCT o.id) as total_orders,
                    SUM(o.total) as total_revenue,
                    COUNT(DISTINCT p.id) as total_products,
                    SUM(p.views) as total_views
                  FROM orders o
                  LEFT JOIN products p ON o.seller_id = p.seller_id
                  WHERE o.seller_id = :seller_id AND o.status IN ('confirmed', 'shipped')";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":seller_id", $seller_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function getCategoryWiseStock()
{
    $sql = "
        SELECT 
            c.id AS category_id,
            c.name AS category_name,
            SUM(p.stock) AS total_stock
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id
        GROUP BY c.id, c.name
        ORDER BY c.name ASC
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt;
}


}
?>
