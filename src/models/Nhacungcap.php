<?php
require_once __DIR__ . '/../../config/Database.php';

class Nhacungcap
{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM Nhacungcap ORDER BY mancc ASC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getById($mancc)
    {
        $stmt = $this->conn->prepare("SELECT * FROM Nhacungcap WHERE mancc = ? LIMIT 1");
        if ($stmt === false)
            return null;
        $stmt->bind_param("i", $mancc);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_assoc() : null;
    }

    public function create($tenncc, $diachi, $dienthoai)
    {
        $stmt = $this->conn->prepare("INSERT INTO Nhacungcap (tenncc, diachi, dienthoai) VALUES (?, ?, ?)");
        if ($stmt === false)
            return false;
        $stmt->bind_param("sss", $tenncc, $diachi, $dienthoai);
        $ok = $stmt->execute();
        if ($ok) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function update($mancc, $tenncc, $diachi, $dienthoai)
    {
        $stmt = $this->conn->prepare("UPDATE Nhacungcap SET tenncc = ?, diachi = ?, dienthoai = ? WHERE mancc = ?");
        if ($stmt === false)
            return false;
        $stmt->bind_param("sssi", $tenncc, $diachi, $dienthoai, $mancc);
        return $stmt->execute();
    }

    public function delete($mancc)
    {
        $stmt = $this->conn->prepare("DELETE FROM Nhacungcap WHERE mancc = ?");
        if ($stmt === false)
            return false;
        $stmt->bind_param("i", $mancc);
        return $stmt->execute();
    }

    public function __destruct()
    {
        if ($this->conn && $this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }
}
