<?php
/**
 * ============================================================
 * FILE: User.php (Model)
 * PURPOSE: User Data Model — Authentication & User Management
 * ============================================================
 * 
 * Handles all database operations for the 'users' table.
 * 
 * KEY FEATURES:
 * - create()              : Register new user (sellers auto-set to 'pending')
 * - login()               : Authenticate via email/password (bcrypt)
 * - readOne()             : Fetch single user by ID
 * - readAll()             : List users with optional role/status filters (admin)
 * - update()              : Update own profile (name, phone, address)
 * - adminUpdate()         : Admin can update all fields including role & status
 * - updateApprovalStatus(): Approve/reject seller accounts
 * - delete()              : Remove user from database
 * - emailExists()         : Check for duplicate email during registration
 * 
 * ROLES: admin, seller, buyer
 * APPROVAL STATUSES: pending, approved, rejected
 */
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $name;
    public $email;
    public $password;
    public $role;
    public $phone;
    public $address;
    public $avatar;

    public $approval_status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // REGISTER NEW USER AND HASH PASSWORD
    public function create() {
        // Automatically mark sellers as pending, buyers as approved
        $this->approval_status = ($this->role === 'seller') ? 'pending' : 'approved';

        $query = "INSERT INTO " . $this->table_name . "
                SET name=:name, email=:email, password=:password, role=:role, 
                    phone=:phone, address=:address, approval_status=:approval_status";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        $this->role = htmlspecialchars(strip_tags($this->role));
        $this->approval_status = htmlspecialchars(strip_tags($this->approval_status));

        // Bind
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":approval_status", $this->approval_status);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // AUTHENTICATE USER LOGIN WITH VERIFICATION
    public function login() {
        $query = "SELECT id, name, email, password, role, phone, address, avatar, approval_status 
                  FROM " . $this->table_name . " 
                  WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->role = $row['role'];
                $this->phone = $row['phone'];
                $this->address = $row['address'];
                $this->avatar = $row['avatar'];
                $this->approval_status = $row['approval_status'];
                return true;
            }
        }
        return false;
    }

    // FETCH SINGLE USER PROFILE BY ID
    public function readOne() {
        $query = "SELECT id, name, email, role, phone, address, avatar, approval_status, created_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->phone = $row['phone'];
            $this->address = $row['address'];
            $this->avatar = $row['avatar'];
            $this->approval_status = $row['approval_status'];
            return true;
        }
        return false;
    }

    // DELETE USER FROM DATABASE
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    // UPDATE OWN PROFILE DATA
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                SET name=:name, phone=:phone, address=:address
                WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // UPDATE ANY USER RECORD AS ADMIN
    public function adminUpdate() {
        $query = "UPDATE " . $this->table_name . "
                SET name=:name, email=:email, role=:role, phone=:phone, address=:address, approval_status=:approval_status, created_at=CURRENT_TIMESTAMP()
                WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":approval_status", $this->approval_status);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // UPDATE SELLER ACCOUNT APPROVAL STATUS
    public function updateApprovalStatus($status) {
        $query = "UPDATE " . $this->table_name . " SET approval_status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    // FETCH ALL USERS FOR ADMIN LIST
    public function readAll($roleFil = null, $statusFil = null) {
        $query = "SELECT id, name, email, role, phone, address, approval_status, created_at 
                  FROM " . $this->table_name . " WHERE 1=1 ";
                  
        if ($roleFil && in_array($roleFil, ['admin', 'buyer', 'seller'])) {
            $query .= " AND role = :role ";
        }
        
        if ($statusFil && in_array($statusFil, ['pending', 'approved', 'rejected'])) {
            $query .= " AND approval_status = :status ";
        }
        
        $query .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        
        if ($roleFil && in_array($roleFil, ['admin', 'buyer', 'seller'])) {
            $stmt->bindParam(':role', $roleFil);
        }
        
        if ($statusFil && in_array($statusFil, ['pending', 'approved', 'rejected'])) {
            $stmt->bindParam(':status', $statusFil);
        }

        $stmt->execute();
        return $stmt;
    }

    // VERIFY IF EMAIL EXISTS AT REGISTRATION
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
}
?>
