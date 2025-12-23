<?php
require_once __DIR__ . '/../../config/Database.php';

class Sanpham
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
        $sql = "SELECT * FROM Sanpham ORDER BY masp ASC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getById($masp)
    {
        $stmt = $this->conn->prepare("SELECT * FROM Sanpham WHERE masp = ? LIMIT 1");
        if ($stmt === false)
            return null;
        $stmt->bind_param("i", $masp);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_assoc() : null;
    }

    public function create($tensp, $gia, $soluong, $mancc)
    {
        $stmt = $this->conn->prepare("INSERT INTO Sanpham (tensp, gia, soluong, mancc) VALUES (?, ?, ?, ?)");
        if ($stmt === false)
            return false;
        $gia = (int) $gia;
        $soluong = (int) $soluong;
        $mancc = (int) $mancc;
        $stmt->bind_param("siii", $tensp, $gia, $soluong, $mancc);
        $ok = $stmt->execute();
        if ($ok) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function update($masp, $tensp, $gia, $soluong, $mancc)
    {
        $stmt = $this->conn->prepare("UPDATE Sanpham SET tensp = ?, gia = ?, soluong = ?, mancc = ? WHERE masp = ?");
        if ($stmt === false)
            return false;
        $gia = (int) $gia;
        $soluong = (int) $soluong;
        $mancc = (int) $mancc;
        $stmt->bind_param("siiii", $tensp, $gia, $soluong, $mancc, $masp);
        return $stmt->execute();
    }

    public function delete($masp)
    {
        $stmt = $this->conn->prepare("DELETE FROM Sanpham WHERE masp = ?");
        if ($stmt === false)
            return false;
        $stmt->bind_param("i", $masp);
        return $stmt->execute();
    }

    public function __destruct()
    {
        if ($this->conn && $this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }
}
