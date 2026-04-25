<?php
/**
 * Simple PDF Generator
 * Note: For production, use a library like FPDF or TCPDF
 * This is a basic HTML to PDF converter using HTML headers
 */

class PDFGenerator {
    
    // Generate Invoice PDF
    public static function generateInvoice($order_data) {
        $html = self::getInvoiceHTML($order_data);
        self::outputPDF($html, "Invoice-{$order_data['id']}.pdf");
    }

    // Generate Analytics Report PDF
    public static function generateAnalyticsReport($analytics_data) {
        $html = self::getAnalyticsHTML($analytics_data);
        $filename = "Analytics-Report-" . date('Y-m-d') . ".pdf";
        self::outputPDF($html, $filename);
    }

    // Generate Seller Report PDF
    public static function generateSellerReport($seller_data) {
        $html = self::getSellerReportHTML($seller_data);
        $filename = "Seller-Report-" . date('Y-m-d') . ".pdf";
        self::outputPDF($html, $filename);
    }

    private static function getInvoiceHTML($order) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Invoice</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { color: #FA761A; font-size: 24px; font-weight: bold; }
                .invoice-details { margin: 20px 0; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #FA761A; color: white; }
                .total { font-size: 18px; font-weight: bold; text-align: right; }
                .footer { margin-top: 40px; text-align: center; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="logo">OrangeShop</div>
                <h2>INVOICE</h2>
            </div>
            
            <div class="invoice-details">
                <p><strong>Order ID:</strong> #' . strtoupper($order['id']) . '</p>
                <p><strong>Date:</strong> ' . date('F j, Y', strtotime($order['created_at'])) . '</p>
                <p><strong>Customer:</strong> ' . htmlspecialchars($order['buyer_name']) . '</p>
                <p><strong>Payment Method:</strong> ' . strtoupper($order['payment_method']) . '</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>' . htmlspecialchars($order['product_title']) . '</td>
                        <td>' . $order['quantity'] . '</td>
                        <td>$' . number_format($order['total'] / $order['quantity'], 2) . '</td>
                        <td>$' . number_format($order['total'], 2) . '</td>
                    </tr>
                </tbody>
            </table>

            <div class="total">
                <p>Subtotal: $' . number_format($order['total'], 2) . '</p>
                <p>Tax (10%): $' . number_format($order['total'] * 0.1, 2) . '</p>
                <p style="color: #FA761A;">TOTAL: $' . number_format($order['total'] * 1.1, 2) . '</p>
            </div>

            <div class="footer">
                <p>Thank you for shopping with OrangeShop!</p>
                <p>For support, contact: support@orangeshop.com</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    private static function getAnalyticsHTML($data) {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Analytics Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { color: #FA761A; font-size: 24px; font-weight: bold; }
                .section { margin: 30px 0; }
                .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }
                .stat-card { border: 2px solid #FA761A; padding: 20px; border-radius: 8px; }
                .stat-value { font-size: 32px; font-weight: bold; color: #FA761A; }
                .stat-label { color: #666; margin-top: 10px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #FA761A; color: white; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="logo">OrangeShop</div>
                <h2>MONTHLY ANALYTICS REPORT</h2>
                <p>' . date('F Y') . '</p>
            </div>
            
            <div class="section">
                <h3>Sales Overview</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">$' . number_format($data['sales_statistics']['total_revenue'] ?? 0, 2) . '</div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">' . number_format($data['sales_statistics']['total_orders'] ?? 0) . '</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">$' . number_format($data['sales_statistics']['average_order_value'] ?? 0, 2) . '</div>
                        <div class="stat-label">Average Order Value</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">' . number_format($data['conversion_rate']['conversion_rate'] ?? 0, 2) . '%</div>
                        <div class="stat-label">Conversion Rate</div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Top Selling Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Sales</th>
                            <th>Views</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach($data['most_sold_products'] as $product) {
            $html .= '
                        <tr>
                            <td>' . htmlspecialchars($product['title']) . '</td>
                            <td>' . htmlspecialchars($product['category_name']) . '</td>
                            <td>' . $product['sales'] . '</td>
                            <td>' . $product['views'] . '</td>
                        </tr>';
        }
        
        $html .= '
                    </tbody>
                </table>
            </div>

            <div class="section">
                <h3>Top Search Terms</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Search Term</th>
                            <th>Search Count</th>
                            <th>Avg Results</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach($data['most_searched_terms'] as $term) {
            $html .= '
                        <tr>
                            <td>' . htmlspecialchars($term['search_term']) . '</td>
                            <td>' . $term['search_count'] . '</td>
                            <td>' . round($term['avg_results']) . '</td>
                        </tr>';
        }
        
        $html .= '
                    </tbody>
                </table>
            </div>

            <div class="footer" style="margin-top: 40px; text-align: center; color: #666;">
                <p>Generated on ' . date('F j, Y g:i A') . '</p>
                <p>OrangeShop Analytics Dashboard</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    private static function getSellerReportHTML($data) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Seller Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { color: #FA761A; font-size: 24px; font-weight: bold; }
                .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }
                .stat-card { border: 2px solid #FA761A; padding: 20px; border-radius: 8px; text-align: center; }
                .stat-value { font-size: 32px; font-weight: bold; color: #FA761A; }
                .stat-label { color: #666; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="logo">OrangeShop</div>
                <h2>SELLER PERFORMANCE REPORT</h2>
                <p>' . date('F Y') . '</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">$' . number_format($data['total_revenue'] ?? 0, 2) . '</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">' . number_format($data['total_orders'] ?? 0) . '</div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">' . number_format($data['total_products'] ?? 0) . '</div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">' . number_format($data['total_views'] ?? 0) . '</div>
                    <div class="stat-label">Total Views</div>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    private static function outputPDF($html, $filename) {
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        // For production, use FPDF or TCPDF library
        // This is a simple HTML output for demonstration
        // Install TCPDF: composer require tecnickcom/tcpdf
        
        echo $html;
    }
}
?>
