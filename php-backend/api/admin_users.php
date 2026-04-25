<?php
/**
 * ============================================================
 * FILE: api/admin_users.php
 * PURPOSE: Admin Users API — User Management by Admins
 * ============================================================
 * 
 * Admin-only endpoint for managing all platform users:
 * GET:    List users (filter by ?role= and ?approval_status=)
 *         or single user by ?id=
 * PUT:    Update user profile (all fields) or just approval status
 *         via ?action=status
 * DELETE: Permanently remove a user by ?id=
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

switch($method) {
    case 'GET':
        // FETCH SINGLE USER OR ALL USERS WITH FILTERS
        if(isset($_GET['id'])) {
            $user->id = $_GET['id'];
            if($user->readOne()) {
                http_response_code(200);
                echo json_encode(array(
                    "id" => $user->id,
                    "name" => $user->name,
                    "email" => $user->email,
                    "role" => $user->role,
                    "phone" => $user->phone,
                    "address" => $user->address,
                    "approval_status" => $user->approval_status
                ));
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "User not found."));
            }
        } else {
            $roleFil = isset($_GET['role']) ? $_GET['role'] : null;
            $statusFil = isset($_GET['approval_status']) ? $_GET['approval_status'] : null;
            $stmt = $user->readAll($roleFil, $statusFil);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode($users);
        }
        break;

    case 'PUT':
        // UPDATE USER APPROVAL STATUS OR FULL PROFILE
        if (isset($_GET['action']) && $_GET['action'] === 'status') {
            if(!empty($data->id) && !empty($data->approval_status)) {
                $user->id = $data->id;
                if($user->updateApprovalStatus($data->approval_status)) {
                    http_response_code(200);
                    echo json_encode(array("message" => "User status updated successfully."));
                } else {
                    http_response_code(503);
                    echo json_encode(array("message" => "Unable to update status."));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Data incomplete."));
            }
        } else {
            if(!empty($data->id)) {
                $user->id = $data->id;
                $user->name = $data->name;
                $user->email = $data->email;
                $user->role = $data->role;
                $user->phone = $data->phone;
                $user->address = $data->address;
                $user->approval_status = $data->approval_status;

                if($user->adminUpdate()) {
                    http_response_code(200);
                    echo json_encode(array("message" => "User updated successfully."));
                } else {
                    http_response_code(503);
                    echo json_encode(array("message" => "Unable to update user."));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Data incomplete."));
            }
        }
        break;

    case 'DELETE':
        // DELETE USER RECORD BY ID
        if(isset($_GET['id'])) {
            $user->id = $_GET['id'];
            if($user->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "User deleted successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete user."));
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
