<?php
/**
 * ============================================================
 * FILE: Product.php (Model)
 * PURPOSE: Product Data Model — Catalog & Inventory Management
 * ============================================================
 * 
 * Handles all database operations for the 'products' table.
 * 
 * KEY FEATURES:
 * - create()          : Add new product (starts as 'pending' until admin publishes)
 * - readAll()         : Paginated product listing with category/search/status filters
 * - countAll()        : Total count for pagination calculations
 * - readOne()         : Fetch single product details (auto-increments view counter)
 * - update()          : Seller updates own product (requires seller_id match)
 * - adminUpdate()     : Admin updates any product (no ownership check)
 * - updateStatus()    : Admin publishes/rejects products
 * - delete()          : Remove product (requires seller ownership)
 * - getBySeller()     : List all products for a specific seller
 * - incrementViews()  : Private — tracks product page views
 * - incrementSales()  : Increase sales count & decrease stock on shipment
 * 
 * STATUSES: pending, published, rejected
 */
class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $seller_id;
    public $category_id;
    public $title;
    public $description;
    public $price;
    public $stock;
    public $image;
    public $status;
    public $views;
    public $sales;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE NEW PRODUCT IN CATALOG
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET seller_id=:seller_id, category_id=:category_id, title=:title,
                    description=:description, price=:price, stock=:stock, image=:image";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":seller_id", $this->seller_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":image", $this->image);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // FETCH PRODUCTS WITH FILTERS AND PAGINATION
    public function readAll($page = 1, $limit = 12, $category = null, $search = null, $status = 'published') {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT p.*, c.name as category_name, u.name as seller_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN users u ON p.seller_id = u.id
                  WHERE 1=1";

        if($status) {
            $query .= " AND p.status = :status";
        }

        if($category) {
            $query .= " AND p.category_id = :category";
        }

        if($search) {
            $query .= " AND (p.title LIKE :search OR p.description LIKE :search)";
        }

        $query .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);

        if($status) {
            $stmt->bindParam(":status", $status);
        }
        if($category) {
            $stmt->bindParam(":category", $category);
        }
        if($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }

        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt;
    }

    // GET TOTAL NUMBER OF MATCHING PRODUCTS FOR PAGINATION
    public function countAll($category = null, $search = null, $status = 'published') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE 1=1";

        if($status) {
            $query .= " AND status = :status";
        }
        if($category) {
            $query .= " AND category_id = :category";
        }
        if($search) {
            $query .= " AND (title LIKE :search OR description LIKE :search)";
        }

        $stmt = $this->conn->prepare($query);

        if($status) {
            $stmt->bindParam(":status", $status);
        }
        if($category) {
            $stmt->bindParam(":category", $category);
        }
        if($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // FETCH DETAILS FOR A SINGLE PRODUCT AND INCREMENT VIEWS
    public function readOne() {
        $query = "SELECT p.*, c.name as category_name, u.name as seller_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN users u ON p.seller_id = u.id
                  WHERE p.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->seller_id = $row['seller_id'];
            $this->category_id = $row['category_id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->stock = $row['stock'];
            $this->image = $row['image'];
            $this->status = $row['status'];
            $this->views = $row['views'];
            $this->sales = $row['sales'];
            
            // Increment views
            $this->incrementViews();
            
            return $row;
        }
        return false;
    }

    // UPDATE PRODUCT RECORD AS SELLER
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                SET category_id=:category_id, title=:title, description=:description,
                    price=:price, stock=:stock, image=:image
                WHERE id=:id AND seller_id=:seller_id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":seller_id", $this->seller_id);

        return $stmt->execute();
    }

    // UPDATE PRODUCT RECORD AS ADMIN IGNORING OWNERSHIP
    public function adminUpdate() {
        $query = "UPDATE " . $this->table_name . "
                SET category_id=:category_id, title=:title, description=:description,
                    price=:price, stock=:stock, image=:image
                WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // CHANGE PRODUCT APPROVAL STATUS
    public function updateStatus($new_status) {
        $query = "UPDATE " . $this->table_name . " SET status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $new_status);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    // PERMANENTLY REMOVE PRODUCT
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id AND seller_id=:seller_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":seller_id", $this->seller_id);
        return $stmt->execute();
    }

    // FETCH ALL PRODUCTS BELONGING TO SPECIFIC SELLER
    public function getBySeller($seller_id) {
        $query = "SELECT p.*, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.seller_id = :seller_id
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":seller_id", $seller_id);
        $stmt->execute();
        return $stmt;
    }

    // INTERNAL METHOD TO BUMP PRODUCT VIEWS
    private function incrementViews() {
        $query = "UPDATE " . $this->table_name . " SET views = views + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
    }

    // INCREASE SALES TALLY AND REDUCE AVAILABLE STOCK SAFELY
    public function incrementSales($quantity = 1) {
        $query = "UPDATE " . $this->table_name . " 
                  SET sales = sales + :quantity, 
                      stock = GREATEST(stock - :quantity, 0) 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quantity", $quantity, PDO::PARAM_INT);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
