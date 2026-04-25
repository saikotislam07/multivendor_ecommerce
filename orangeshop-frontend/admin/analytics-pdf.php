<?php
session_start();
require_once '../config/config.php';
requireAuth('admin'); // Only admins

require_once '../libs/fpdf.php'; // Adjust path if needed

// Suppress warnings for PDF generation
ini_set('display_errors', 0);
error_reporting(0);

// Function to fetch API data
function fetchApiData($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// Base URL of backend API
$apiBase = 'http://localhost/orange/php-backend/api/analytics.php';

// Fetch dashboard data
$dashboard = fetchApiData($apiBase . '?action=dashboard');
$categoryStock = fetchApiData($apiBase . '?action=category-stock');

// Defensive defaults
$dashboard = is_array($dashboard) ? $dashboard : [];
$categoryStock = is_array($categoryStock) ? $categoryStock : [];

$salesStats = $dashboard['sales_statistics'] ?? [];
$mostSold = $dashboard['most_sold_products'] ?? [];
$mostViewed = $dashboard['most_viewed_products'] ?? [];
$mostSearched = $dashboard['most_searched_terms'] ?? [];

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Admin Analytics Report',0,1,'C');
$pdf->Ln(5);

// Sales Stats
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Sales Statistics',0,1);
$pdf->SetFont('Arial','',11);

$pdf->Cell(50,8,'Total Orders',1);
$pdf->Cell(50,8,'Revenue',1);
$pdf->Cell(50,8,'Shipped',1);
$pdf->Cell(50,8,'Cancelled',1);
$pdf->Ln();

$pdf->Cell(50,8, $salesStats['total_orders'] ?? 0, 1);
$pdf->Cell(50,8, '৳' . ($salesStats['revenue'] ?? 0), 1);
$pdf->Cell(50,8, $salesStats['shipped'] ?? 0, 1);
$pdf->Cell(50,8, $salesStats['cancelled'] ?? 0, 1);
$pdf->Ln(15);

// Top Viewed Products
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Top Viewed Products',0,1);
$pdf->SetFont('Arial','',11);
if (!empty($mostViewed)) {
    foreach ($mostViewed as $p) {
        $title = $p['title'] ?? 'N/A';
        $views = $p['views'] ?? 0;
        $pdf->Cell(0,8,"$title (Views: $views)",0,1);
    }
} else {
    $pdf->Cell(0,8,'No data available',0,1);
}
$pdf->Ln(5);

// Top Sold Products
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Top Selling Products',0,1);
$pdf->SetFont('Arial','',11);
if (!empty($mostSold)) {
    foreach ($mostSold as $p) {
        $title = $p['title'] ?? 'N/A';
        $sales = $p['sales'] ?? 0;
        $pdf->Cell(0,8,"$title (Sales: $sales)",0,1);
    }
} else {
    $pdf->Cell(0,8,'No data available',0,1);
}
$pdf->Ln(5);

// Most Searched Terms
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Most Searched Terms',0,1);
$pdf->SetFont('Arial','',11);
if (!empty($mostSearched)) {
    foreach ($mostSearched as $s) {
        $term = $s['search_term'] ?? 'N/A';
        $results = $s['results_count'] ?? 0;
        $pdf->Cell(0,8,"$term (Results: $results)",0,1);
    }
} else {
    $pdf->Cell(0,8,'No data available',0,1);
}
$pdf->Ln(5);

// Category-wise Stock
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Category-wise Stock',0,1);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(80,8,'Category',1);
$pdf->Cell(40,8,'Available Stock',1);
$pdf->Ln();

$pdf->SetFont('Arial','',11);
$totalStock = 0;
if (!empty($categoryStock)) {
    foreach ($categoryStock as $row) {
        $category = $row['category_name'] ?? 'N/A';
        $stock = (int)($row['total_stock'] ?? 0);
        $totalStock += $stock;
        $pdf->Cell(80,8,$category,1);
        $pdf->Cell(40,8,$stock,1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(120,8,'No data available',1);
    $pdf->Ln();
}
$pdf->SetFont('Arial','B',11);
$pdf->Cell(80,8,'Total',1);
$pdf->Cell(40,8,$totalStock,1);

// Output PDF for download
$pdf->Output('D','analytics-report.pdf');
exit;
