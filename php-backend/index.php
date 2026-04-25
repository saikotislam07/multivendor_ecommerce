<?php
/**
 * OrangeShop E-Commerce API
 * Version 1.0
 */

header("Content-Type: application/json; charset=UTF-8");

$response = array(
    "name" => "OrangeShop E-Commerce API",
    "version" => "1.0.0",
    "status" => "active",
    "message" => "Backend API is running successfully!",
    "endpoints" => array(
        "authentication" => "/api/auth.php",
        "products" => "/api/products.php",
        "orders" => "/api/orders.php",
        "categories" => "/api/categories.php",
        "analytics" => "/api/analytics.php",
        "pdf" => "/api/pdf.php"
    ),
    "documentation" => "See SETUP_GUIDE.md for complete API reference",
    "demo_accounts" => array(
        array("email" => "admin@gmail.com", "password" => "123456", "role" => "admin"),
        array("email" => "seller@gmail.com", "password" => "123456", "role" => "seller"),
        array("email" => "buyer@gmail.com", "password" => "123456", "role" => "buyer")
    )
);

http_response_code(200);
echo json_encode($response, JSON_PRETTY_PRINT);
?>
