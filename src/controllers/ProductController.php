<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $model;

    public function __construct()
    {
        $this->model = new Product();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Trả về danh sách sản phẩm (hỗ trợ search qua GET[search])
    public function list()
    {
        $products = $this->model->getAll();
        $search = trim($_GET['search'] ?? '');
        if ($search !== '') {
            $searchLower = mb_strtolower($search);
            $products = array_filter($products, function ($p) use ($searchLower) {
                return mb_stripos($p['name'], $searchLower) !== false;
            });
        }
        return array_values($products);
    }

    // Xử lý thêm sản phẩm (POST từ modal)
    public function store()
    {
        $name = trim($_POST['name'] ?? '');
        $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;
        $price = isset($_POST['price']) ? (int) $_POST['price'] : 0;
        $this->model->create($name, $quantity, $price);
        header('Location: ./index.php');
        exit;
    }

    // Lấy thông tin chi tiết product
    public function getById($id)
    {
        return $this->model->getById((int) $id);
    }

    // Xử lý cập nhật
    public function update($id)
    {
        $id = (int) $id;
        $product = $this->model->getById($id);
        $name = trim($_POST['name'] ?? $product['name']);
        $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : (int) $product['quantity'];
        $price = isset($_POST['price']) ? (int) $_POST['price'] : (int) $product['price'];
        $this->model->update($id, $name, $quantity, $price);
        header('Location: ./index.php');
        exit;
    }

    // Xóa sản phẩm theo id
    public function delete($id)
    {
        $id = (int) $id;
        $this->model->delete($id);
        header('Location: ./index.php');
        exit;
    }

    /**
     * Simplified import: expects header row with at least `name` column.
     * Optional columns: `id`, `quantity`, `price`. Both quantity and price are stored as integers.
     */
    public function importFromFile(string $filePath): array
    {
        require_once __DIR__ . '/../../simplexlsx/src/SimpleXLSX.php';

        $xlsx = \Shuchkin\SimpleXLSX::parse($filePath);
        if (!$xlsx) {
            return ['success' => false, 'error' => \Shuchkin\SimpleXLSX::parseError()];
        }

        $rows = $xlsx->rows();
        if (count($rows) <= 1) {
            return ['success' => false, 'error' => 'Không có dữ liệu trong file.'];
        }

        $header = isset($rows[0]) && is_array($rows[0]) ? $rows[0] : [];
        $map = [];
        foreach ($header as $i => $h) {
            $hNorm = mb_strtolower(trim((string) $h));
            if ($hNorm === '')
                continue;
            if (strpos($hNorm, 'id') !== false)
                $map['id'] = $i;
            if (strpos($hNorm, 'name') !== false || strpos($hNorm, 'tên') !== false)
                $map['name'] = $i;
            if (strpos($hNorm, 'quantity') !== false || strpos($hNorm, 'số lượng') !== false)
                $map['quantity'] = $i;
            if (strpos($hNorm, 'price') !== false || strpos($hNorm, 'giá') !== false)
                $map['price'] = $i;
        }

        if (!isset($map['name'])) {
            return ['success' => false, 'error' => 'Không tìm thấy cột tên sản phẩm trong header.'];
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        for ($r = 1; $r < count($rows); $r++) {
            $row = $rows[$r];
            $rawName = isset($map['name']) ? trim((string) ($row[$map['name']] ?? '')) : '';
            if ($rawName === '') {
                $skipped++;
                continue;
            }

            $rawId = isset($map['id']) ? trim((string) ($row[$map['id']] ?? '')) : '';
            $id = (is_numeric($rawId) ? (int) $rawId : null);

            $quantity = 0;
            if (isset($map['quantity'])) {
                $qRaw = trim((string) ($row[$map['quantity']] ?? ''));
                $qNum = preg_replace('/[^0-9.\-]/', '', $qRaw);
                $quantity = (int) round((float) $qNum);
            }

            $price = 0;
            if (isset($map['price'])) {
                $pRaw = trim((string) ($row[$map['price']] ?? ''));
                $pNum = preg_replace('/[^0-9.,\-]/', '', $pRaw);
                if (strpos($pNum, ',') !== false && strpos($pNum, '.') === false) {
                    $pNum = str_replace(',', '.', $pNum);
                } else {
                    $pNum = str_replace(',', '', $pNum);
                }
                $price = (int) round((float) $pNum);
            }

            if ($id !== null) {
                $existing = $this->model->getById($id);
                if ($existing) {
                    $ok = $this->model->update($id, $rawName !== '' ? $rawName : $existing['name'], $quantity, $price);
                    if ($ok) {
                        $updated++;
                    } else {
                        $errors[] = "Dòng " . ($r + 1) . ": cập nhật ID {$id} thất bại.";
                    }
                    continue;
                }
            }

            $newId = $this->model->create($rawName, $quantity, $price);
            if ($newId === false) {
                $errors[] = "Dòng " . ($r + 1) . ": thêm vào thất bại.";
            } else {
                $inserted++;
            }
        }

        return ['success' => true, 'inserted' => $inserted, 'updated' => $updated, 'skipped' => $skipped, 'errors' => $errors];
    }

    /**
     * Export products to an .xlsx file and send to client
     */
    public function exportToExcel()
    {
        require_once __DIR__ . '/../../simplexlsxgen/src/SimpleXLSXGen.php';

        $products = $this->list();
        // style the header: light green background + bold black text
        $headerColor = '#C6EFCE'; // light green
        /** @var string[] $header */
        $header = [
            "<style bgcolor=\"{$headerColor}\" color=\"#000000\"><b>ID</b></style>",
            "<style bgcolor=\"{$headerColor}\" color=\"#000000\"><b>Tên sản phẩm</b></style>",
            "<style bgcolor=\"{$headerColor}\" color=\"#000000\"><b>Số lượng</b></style>",
            "<style bgcolor=\"{$headerColor}\" color=\"#000000\"><b>Giá bán</b></style>",
        ];
        $data = [$header];
        foreach ($products as $p) {
            $data[] = [
                $p['id'],
                $p['name'],
                $p['quantity'],
                $p['price'],
            ];
        }

        \Shuchkin\SimpleXLSXGen::fromArray($data)->downloadAs('products.xlsx');
        exit;
    }
}
