<?php
/**
 * ============================================================
 * FILE: api/products.php
 * PURPOSE: Products API — Full CRUD with Search & Pagination
 * ============================================================
 * 
 * RESTful endpoint for product management:
 * 
 * GET:    List products (paginated, filterable by category/search/status)
 *         Single product by ?id=  |  Seller products by ?seller_id=
 *         Also tracks search queries via Analytics model
 * POST:   Create new product (seller submits, starts as 'pending')
 * PUT:    Update product — admin (no ownership check) or seller (requires seller_id)
 *         Status update via ?action=status (admin publishes/rejects)
 * DELETE: Remove product (requires product id + seller_id)
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Product.php';
include_once '../models/Analytics.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);
$analytics = new Analytics($db);

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            // FETCH SINGLE PRODUCT BY ID
            $result = $product->readOne();
            
            if($result) {
                http_response_code(200);
                echo json_encode($result);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Product not found."));
            }
        } elseif(isset($_GET['seller_id'])) {
            // FETCH ALL PRODUCTS FOR A SPECIFIC SELLER
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode($products);
        } else {
            // PAGINATED FETCH ALL PRODUCTS WITH CATEGORY/SEARCH FILTERS
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
            $category = isset($_GET['category']) ? $_GET['category'] : null;
            $search = isset($_GET['search']) ? $_GET['search'] : null;
            $status = isset($_GET['status']) ? $_GET['status'] : 'published';

            // TRACK SEARCH TERM FOR ANALYTICS
            if($search) {
                $total = $product->countAll($category, $search, $status);
                $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
                $analytics->trackSearch($search, $total, $user_id);
            }

            $stmt = $product->readAll($page, $limit, $category, $search, $status);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $total = $product->countAll($category, $search, $status);

            http_response_code(200);
            echo json_encode(array(
                "products" => $products,
                "total" => $total,
                "page" => $page,
                "pages" => ceil($total / $limit)
            ));
        }
        break;

    case 'POST':
        // CREATE NEW PRODUCT AS SELLER (PENDING ADMIN APPROVAL)
        if(
            !empty($data->seller_id) &&
            !empty($data->category_id) &&
            !empty($data->title) &&
            !empty($data->price) &&
            !empty($data->stock)
        ) {
            $product->seller_id = $data->seller_id;
            $product->category_id = $data->category_id;
            $product->title = $data->title;
            $product->description = $data->description ?? '';
            $product->price = $data->price;
            $product->stock = $data->stock;
            $product->image = $data->image ?? '';

            if($product->create()) {
                http_response_code(201);
                echo json_encode(array(
                    "message" => "Product created successfully. Pending admin approval.",
                    "id" => $product->id
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create product."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create product. Data incomplete."));
        }
        break;

    case 'PUT':
        // Update product
        if(isset($_GET['action']) && $_GET['action'] === 'status') {
            // UPDATE PRODUCT STATUS (ADMIN APPROVAL/REJECTION)
            if(!empty($data->id) && !empty($data->status)) {
                $product->id = $data->id;
                
                if($product->updateStatus($data->status)) {
                    http_response_code(200);
                    echo json_encode(array("message" => "Product status updated."));
                } else {
                    http_response_code(503);
                    echo json_encode(array("message" => "Unable to update status."));
                }
            }
        } else {
            // REGULAR PRODUCT DETAILS UPDATE
            if(!empty($data->id)) {
                $product->id = $data->id;
                $product->category_id = $data->category_id;
                $product->title = $data->title;
                $product->description = $data->description;
                $product->price = $data->price;
                $product->stock = $data->stock;
                $product->image = $data->image;

                // ADMIN UPDATE (NO OWNERSHIP REQUIREMENT)
                if(isset($data->role) && $data->role === 'admin') {
                    if($product->adminUpdate()) {
                        http_response_code(200);
                        echo json_encode(array("message" => "Product updated successfully."));
                    } else {
                        http_response_code(503);
                        echo json_encode(array("message" => "Unable to update product."));
                    }
                }
                // SELLER UPDATE (MUST OWN THE PRODUCT)
                elseif(!empty($data->seller_id)) {
                    $product->seller_id = $data->seller_id;
                    if($product->update()) {
                        http_response_code(200);
                        echo json_encode(array("message" => "Product updated successfully."));
                    } else {
                        http_response_code(503);
                        echo json_encode(array("message" => "Unable to update product."));
                    }
                } else {
                    http_response_code(400);
                    echo json_encode(array("message" => "Data incomplete."));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Data incomplete."));
            }
        }
        break;

    case 'DELETE':
        // DELETE PRODUCT (SELLER OWNS)
        if(!empty($data->id) && !empty($data->seller_id)) {
            $product->id = $data->id;
            $product->seller_id = $data->seller_id;

            if($product->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "Product deleted."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete product."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Data incomplete."));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>
