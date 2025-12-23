
<?php
require_once __DIR__ . '/../Service/TrangChuService.php';

class TrangChuController
{
    private $service;

    public function __construct()
    {
        $this->service = new TrangChuService();
    }

    // Lấy danh sách sản phẩm kèm nhà cung cấp, có thể tìm kiếm
    public function list()
    {
        $search = $_GET['search'] ?? null;
        return $this->service->getSanphamWithNhacungcap($search);
    }

    // Lấy danh sách nhà cung cấp
    public function nhacungcapList()
    {
        return $this->service->getAllNhacungcap();
    }

    /**
     * Thêm sản phẩm mới
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
            $tensp = $_POST['tensp'] ?? '';
            $gia = $_POST['gia'] ?? 0;
            $soluong = $_POST['soluong'] ?? 0;
            $mancc = $_POST['mancc'] ?? null;

            $ok = $this->service->addSanpham($tensp, $gia, $soluong, $mancc);

            if ($ok) {
                $_SESSION['flash_success'] = 'Thêm sản phẩm thành công!';
            } else {
                $_SESSION['flash_error'] = 'Thêm sản phẩm thất bại!';
            }

            header('Location: index.php');
            exit;
        }
    }

    /**
     * Xoá sản phẩm
     */
    public function delete($masp)
    {
        $ok = $this->service->deleteSanpham($masp);

        if ($ok) {
            $_SESSION['flash_success'] = 'Xoá sản phẩm thành công!';
        } else {
            $_SESSION['flash_error'] = 'Xoá sản phẩm thất bại!';
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
            $masp = $_POST['masp'] ?? null;
            $tensp = $_POST['tensp'] ?? '';
            $gia = $_POST['gia'] ?? 0;
            $soluong = $_POST['soluong'] ?? 0;
            $mancc = $_POST['mancc'] ?? null;

            if (!$masp) {
                $_SESSION['flash_error'] = 'ID sản phẩm không hợp lệ!';
                header('Location: index.php');
                exit;
            }

            $ok = $this->service->updateSanpham($masp, $tensp, $gia, $soluong, $mancc);

            if ($ok) {
                $_SESSION['flash_success'] = 'Cập nhật sản phẩm thành công!';
            } else {
                $_SESSION['flash_error'] = 'Cập nhật sản phẩm thất bại!';
            }

            header('Location: index.php');
            exit;
        }
    }
}
