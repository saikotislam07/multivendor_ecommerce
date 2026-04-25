<?php

session_start();
require_once '../config/config.php';
require_once '../config/api.php';
require_once '../libs/fpdf.php';
requireAuth('buyer');

// GET ORDER ID FROM QUERY STRING
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($orderId <= 0) die('Invalid order ID.');

// FETCH ALL ORDERS FOR THIS BUYER
$buyerId = $_SESSION['user']['id'];
$orders = apiRequest("/orders?buyer_id=$buyerId");
$orders = is_array($orders) ? $orders : [];

$order = null;
foreach ($orders as $o) {
    if ($o['id'] == $orderId) {
        $order = $o;
        break;
    }
}

if (!$order) die('Order not found.');

// PREPARE ITEMS FOR MULTI-PRODUCT SUPPORT
$items = $order['items'] ?? [
    [
        'title' => $order['product_title'] ?? 'N/A',
        'quantity' => $order['quantity'] ?? 1,
        'price' => $order['price'] ?? ($order['total'] / max(1, $order['quantity'])),
        'total' => $order['total'] ?? 0
    ]
];

// DETERMINE INVOICE DATE
$invoiceDate = $order['created_at'] ?? date('Y-m-d H:i:s');

// CHECK IF USER REQUESTED PDF DOWNLOAD
if (isset($_GET['download']) && $_GET['download'] === 'pdf') {

    $pdf = new FPDF('P','mm','A4');
    $pdf->AddPage();

    // ADD OPTIONAL LOGO
    $logoPath = '../assets/logo.png';
    if(file_exists($logoPath)) $pdf->Image($logoPath,10,8,30);

    $pdf->SetFont('Arial','B',18);
    $pdf->Cell(0,10,'Invoice',0,1,'C');
    $pdf->Ln(5);

    // PRINT BUYER AND ORDER INFO
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,8,'Invoice #:',0,0);
    $pdf->Cell(0,8,$order['id'],0,1);
    $pdf->Cell(50,8,'Invoice Date:',0,0);
    $pdf->Cell(0,8,$invoiceDate,0,1);
    $pdf->Cell(50,8,'Buyer Name:',0,0);
    $pdf->Cell(0,8,$_SESSION['user']['name'],0,1);
    $pdf->Cell(50,8,'Payment Method:',0,0);
    $pdf->Cell(0,8,ucfirst($order['payment_method']),0,1);
    $pdf->Cell(50,8,'Order Status:',0,0);
    $pdf->Cell(0,8,ucfirst($order['status']),0,1);
    $pdf->Cell(50,8,'Shipping Address:',0,0);
    $pdf->MultiCell(0,8,$order['shipping_address'],0,1);
    $pdf->Ln(5);

    // RENDER TABLE HEADER
    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(220,220,220);
    $pdf->Cell(80,10,'Product',1,0,'C',true);
    $pdf->Cell(30,10,'Quantity',1,0,'C',true);
    $pdf->Cell(40,10,'Unit Price',1,0,'C',true);
    $pdf->Cell(40,10,'Total',1,1,'C',true);

    // RENDER TABLE DATA
    $pdf->SetFont('Arial','',12);
    $grandTotal = 0;
    foreach($items as $item){
        $pdf->Cell(80,10,$item['title'],1);
        $pdf->Cell(30,10,$item['quantity'],1,0,'C');
        $pdf->Cell(40,10,'৳'.number_format($item['price'],2),1,0,'R');
        $pdf->Cell(40,10,'৳'.number_format($item['total'],2),1,1,'R');
        $grandTotal += $item['total'];
    }

    // PRINT GRAND TOTAL
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(150,10,'Grand Total',1);
    $pdf->Cell(40,10,'৳'.number_format($grandTotal,2),1,1,'R');

    // PRINT FOOTER
    $pdf->Ln(15);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(0,8,'Thank you for shopping with us!',0,1,'C');

    $pdf->Output('D',"invoice_order_{$order['id']}.pdf");
    exit;
}

// IF NOT DOWNLOADING, SHOW HTML PREVIEW
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order['id'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; }
        h1 { text-align: center; color: #333; }
        .invoice-info, .buyer-info { margin-bottom: 20px; }
        .invoice-info table, .items-table { width: 100%; border-collapse: collapse; }
        .invoice-info td, .items-table td, .items-table th { border: 1px solid #000; padding: 8px; }
        .items-table th { background-color: #f2f2f2; }
        .grand-total { text-align: right; margin-top: 15px; font-weight: bold; }
        .download-btn { display: inline-block; margin-top: 20px; padding:10px 15px; background-color:#4CAF50; color:#fff; text-decoration:none; border-radius:5px; }
    </style>
</head>
<body>
<h1>Invoice #<?= $order['id'] ?></h1>
<div class="invoice-info">
    <table>
        <tr>
            <td>Invoice Date:</td>
            <td><?= $invoiceDate ?></td>
        </tr>
        <tr>
            <td>Buyer Name:</td>
            <td><?= htmlspecialchars($_SESSION['user']['name']) ?></td>
        </tr>
        <tr>
            <td>Payment Method:</td>
            <td><?= ucfirst($order['payment_method']) ?></td>
        </tr>
        <tr>
            <td>Order Status:</td>
            <td><?= ucfirst($order['status']) ?></td>
        </tr>
        <tr>
            <td>Shipping Address:</td>
            <td><?= htmlspecialchars($order['shipping_address']) ?></td>
        </tr>
    </table>
</div>

<div class="items">
    <table class="items-table">
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Total</th>
        </tr>
        <?php
        $grandTotal = 0;
        foreach($items as $item):
            $grandTotal += $item['total'];
        ?>
        <tr>
            <td><?= htmlspecialchars($item['title']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>৳<?= number_format($item['price'],2) ?></td>
            <td>৳<?= number_format($item['total'],2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="grand-total">
    Grand Total: ৳<?= number_format($grandTotal,2) ?>
</div>

<a class="download-btn" href="?id=<?= $order['id'] ?>&download=pdf">Download PDF</a>

</body>
</html>
