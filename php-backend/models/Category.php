<?php
/**
 * ============================================================
 * FILE: Category.php (Model)
 * PURPOSE: Category Data Model — Product Classification
 * ============================================================
 * 
 * CRUD operations for the 'categories' table.
 * Categories are managed exclusively by admins and used by
 * sellers when creating products and by buyers when filtering.
 * 
 * METHODS: create(), readAll(), readOne(), update(), delete()
 */
class Category {
    private $conn;
    private $table_name = "categories";

    public $id;
    public $name;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE A NEW CATEGORY RECORD
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET name=:name, description=:description";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);

        return $stmt->execute();
    }

    // FETCH ALL CATEGORIES FROM DATABASE
    public function readAll() {
        $query = "SELECT id, name, description, created_at 
                  FROM " . $this->table_name . " 
                  ORDER BY name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // FETCH SPECIFIC CATEGORY DETAILS BY ID
    public function readOne() {
        $query = "SELECT id, name, description, created_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->name = $row['name'];
            $this->description = $row['description'];
            return true;
        }
        return false;
    }

    // UPDATE CATEGORY INFORMATION
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                SET name=:name, description=:description
                WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // DELETE A CATEGORY FROM DATABASE
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
