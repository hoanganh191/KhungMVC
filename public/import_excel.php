<?php
session_start();
require_once __DIR__ . '/../src/controllers/ProductController.php';

$controller = new ProductController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileOk = !empty($_FILES['xlsx_file']) && $_FILES['xlsx_file']['error'] === UPLOAD_ERR_OK;

    if ($fileOk) {
        $tmp = $_FILES['xlsx_file']['tmp_name'];
        $res = $controller->importFromFile($tmp);

        if (!empty($res['success'])) {
            $labels = ['inserted' => 'Thêm', 'updated' => 'Cập nhật', 'skipped' => 'Bỏ qua'];
            $parts = [];
            foreach ($labels as $k => $label) {
                if (!empty($res[$k]))
                    $parts[] = $label . ': ' . (int) $res[$k];
            }
            $_SESSION['flash_success'] = 'Nhập file Excel thành công' . ($parts ? ' — ' . implode(' • ', $parts) : '.');

            if (!empty($res['errors'])) {
                $_SESSION['flash_error'] = 'Một số hàng không được xử lý: ' . implode('; ', array_slice($res['errors'], 0, 10));
            }
        } else {
            $_SESSION['flash_error'] = 'Lỗi khi nhập Excel: ' . ($res['error'] ?? 'Không xác định');
        }
    } else {
        $_SESSION['flash_error'] = 'Lỗi upload file.';
    }

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nhập Excel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">Nhập Excel (.xlsx)</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($_SESSION['flash_success']);
                        unset($_SESSION['flash_success']); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($_SESSION['flash_error']);
                        unset($_SESSION['flash_error']); ?>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Chọn file .xlsx</label>
                        <input type="file" name="xlsx_file" accept=".xlsx" class="form-control" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Upload và Nhập</button>
                        <a href="index.php" class="btn btn-secondary">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>