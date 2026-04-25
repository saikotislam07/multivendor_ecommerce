<?php
/**
 * ============================================================
 * FILE: api/auth.php
 * PURPOSE: Authentication API — Register, Login, Profile, Update
 * ============================================================
 * 
 * RESTful endpoint handling user authentication actions via
 * the ?action= query parameter:
 * 
 * ACTIONS:
 * - register : POST — Create new user (buyer auto-approved, seller pending)
 * - login    : POST — Authenticate and return user data (blocks pending/rejected)
 * - profile  : GET  — Fetch user profile by ?id=
 * - update   : POST — Update user name, phone, address
 * 
 * Uses bcrypt password hashing. No JWT — sessions managed on frontend.
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'register':
        if(
            !empty($data->name) &&
            !empty($data->email) &&
            !empty($data->password) &&
            !empty($data->role)
        ) {
            // CHECK IF EMAIL ALREADY EXISTS WHEN REGISTERING
            if($user->emailExists()) {
                http_response_code(400);
                echo json_encode(array("message" => "Email already exists."));
                break;
            }

            $user->name = $data->name;
            $user->password = $data->password;
            $user->role = $data->role;
            $user->phone = isset($data->phone) ? $data->phone : null;
            $user->address = isset($data->address) ? $data->address : null;

            if($user->create()) {
                http_response_code(201);
                echo json_encode(array(
                    "message" => "User registered successfully.",
                    "user" => array(
                        "id" => $user->id,
                        "name" => $user->name,
                        "email" => $data->email,
                        "role" => $user->role,
                        "approval_status" => $user->approval_status
                    )
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to register user."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to register. Data is incomplete."));
        }
        break;

    case 'login':
        // HANDLE LOGIN AND CHECK APPROVAL STATUS
        if(!empty($data->email) && !empty($data->password)) {
            $user->email = $data->email;
            $user->password = $data->password;

            if($user->login()) {
                if ($user->approval_status === 'pending') {
                    http_response_code(403);
                    echo json_encode(array("message" => "Your account is pending admin approval."));
                } elseif ($user->approval_status === 'rejected') {
                    http_response_code(403);
                    echo json_encode(array("message" => "Your account has been rejected. Please contact support."));
                } else {
                    http_response_code(200);
                    echo json_encode(array(
                        "message" => "Login successful.",
                        "user" => array(
                            "id" => $user->id,
                            "name" => $user->name,
                            "email" => $data->email,
                            "role" => $user->role,
                            "phone" => $user->phone,
                            "address" => $user->address,
                            "avatar" => $user->avatar,
                            "approval_status" => $user->approval_status
                        )
                    ));
                }
            } else {
                http_response_code(401);
                echo json_encode(array("message" => "Invalid credentials."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Email and password required."));
        }
        break;

    case 'profile':
        // GET SINGLE USER PROFILE BY ID
        if(!empty($_GET['id'])) {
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
                    "avatar" => $user->avatar
                ));
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "User not found."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "User ID required."));
        }
        break;

    case 'update':
        // UPDATE USER PROFILE DATA
        if(!empty($data->id)) {
            $user->id = $data->id;
            $user->name = $data->name;
            $user->phone = $data->phone;
            $user->address = $data->address;

            if($user->update()) {
                http_response_code(200);
                echo json_encode(array("message" => "Profile updated successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to update profile."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "User ID required."));
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(array("message" => "Invalid action."));
        break;
}
?>
