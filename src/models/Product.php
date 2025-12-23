<?php
require_once __DIR__ . '/../../config/Database.php';

class Product
{
    private $db;
    private $conn;

    public function __construct()
    {
        // Adjust defaults as needed; change 'your_db' to your database name
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM products ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
        if ($stmt === false)
            return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_assoc() : null;
    }

    public function create($name, $quantity, $price)
    {
        $stmt = $this->conn->prepare("INSERT INTO products (name, quantity, price) VALUES (?, ?, ?)");
        if ($stmt === false)
            return false;
        $price = (int) $price;
        $stmt->bind_param("sii", $name, $quantity, $price);
        $ok = $stmt->execute();
        if ($ok) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function update($id, $name, $quantity, $price)
    {
        $stmt = $this->conn->prepare("UPDATE products SET name = ?, quantity = ?, price = ? WHERE id = ?");
        if ($stmt === false)
            return false;
        $price = (int) $price;
        $stmt->bind_param("siii", $name, $quantity, $price, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt === false)
            return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Import products from an array of rows: [name, quantity, price]
     * Returns true on success, false on failure.
     */
    public function importFromArray(array $rows)
    {
        if (!$this->conn) {
            return false;
        }

        $this->conn->begin_transaction();
        $stmt = $this->conn->prepare("INSERT INTO products (name, quantity, price) VALUES (?, ?, ?)");
        if ($stmt === false) {
            $this->conn->rollback();
            return false;
        }

        try {
            foreach ($rows as $r) {
                $name = trim($r[0] ?? '');
                if ($name === '') {
                    continue; // skip empty name rows
                }
                $quantity = isset($r[1]) ? (int) $r[1] : 0;
                $price = isset($r[2]) ? (int) round($r[2]) : 0;
                $stmt->bind_param("sii", $name, $quantity, $price);
                if (!$stmt->execute()) {
                    throw new Exception($stmt->error);
                }
            }
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function __destruct()
    {
        if ($this->conn && $this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }
}
