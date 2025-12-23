<?php
require_once __DIR__ . '/../models/Sanpham.php';
require_once __DIR__ . '/../models/Nhacungcap.php';

class TrangChuService
{
    private $sanphamModel;
    private $nhacungcapModel;

    public function __construct()
    {
        $this->sanphamModel = new Sanpham();
        $this->nhacungcapModel = new Nhacungcap();
    }

    /**
     * Lấy danh sách sản phẩm kèm thông tin nhà cung cấp
     * @param string|null $search
     * @return array
     */
    public function getSanphamWithNhacungcap($search = null)
    {
        $conn = (new \Database())->getConnection();
        $sql = "SELECT sp.*, ncc.tenncc, ncc.diachi, ncc.dienthoai FROM Sanpham sp ";
        $sql .= "LEFT JOIN Nhacungcap ncc ON sp.mancc = ncc.mancc";
        $params = [];
        if ($search) {
            $sql .= " WHERE sp.tensp LIKE ?";
            $params[] = "%$search%";
        }
        $sql .= " ORDER BY sp.masp ASC";
        $stmt = $conn->prepare($sql);
        if ($params) {
            $stmt->bind_param("s", ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    /**
     * Lấy danh sách nhà cung cấp
     */
    public function getAllNhacungcap()
    {
        return $this->nhacungcapModel->getAll();
    }

    /**
     * Thêm sản phẩm mới vào bảng Sanpham
     */
    public function addSanpham($tensp, $gia, $soluong, $mancc)
    {
        // Gọi qua model Sanpham thay vì thao tác trực tiếp DB
        return $this->sanphamModel->create($tensp, $gia, $soluong, $mancc);
    }

    /**
     * Xoá sản phẩm khỏi bảng Sanpham
     */
    public function deleteSanpham($masp)
    {
        return $this->sanphamModel->delete($masp);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function updateSanpham($masp, $tensp, $gia, $soluong, $mancc)
    {
        return $this->sanphamModel->update($masp, $tensp, $gia, $soluong, $mancc);
    }
}
