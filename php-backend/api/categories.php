<?php
/**
 * ============================================================
 * FILE: api/categories.php
 * PURPOSE: Categories API — CRUD for Product Categories
 * ============================================================
 * 
 * Admin-only management of product categories:
 * GET:    List all categories or single by ?id=
 * POST:   Create new category (name + description)
 * PUT:    Update existing category
 * DELETE: Remove category (may fail if products are linked)
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Category.php';

$database = new Database();
$db = $database->getConnection();
$category = new Category($db);

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            // FETCH SINGLE CATEGORY BY ID
            $category->id = $_GET['id'];
            
            if($category->readOne()) {
                http_response_code(200);
                echo json_encode(array(
                    "id" => $category->id,
                    "name" => $category->name,
                    "description" => $category->description
                ));
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Category not found."));
            }
        } else {
            // FETCH ALL CATEGORIES
            $stmt = $category->readAll();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode($categories);
        }
        break;

    case 'POST':
        // CREATE NEW CATEGORY (ADMIN ONLY)
        if(!empty($data->name)) {
            $category->name = $data->name;
            $category->description = $data->description ?? '';

            if($category->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "Category created successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create category."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Category name required."));
        }
        break;

    case 'PUT':
        // UPDATE EXISTING CATEGORY (ADMIN ONLY)
        if(!empty($data->id) && !empty($data->name)) {
            $category->id = $data->id;
            $category->name = $data->name;
            $category->description = $data->description ?? '';

            if($category->update()) {
                http_response_code(200);
                echo json_encode(array("message" => "Category updated successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to update category."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Data incomplete."));
        }
        break;

    case 'DELETE':
        // DELETE CATEGORY (FAILS IF PRODUCTS ARE LINKED)
        if(!empty($data->id)) {
            $category->id = $data->id;

            if($category->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "Category deleted."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete category. It may have associated products."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Category ID required."));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>
