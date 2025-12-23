<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/controllers/ProductController.php';

$controller = new ProductController();

// Handle adding product from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $controller->store();
}

// Handle updating product from edit modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $controller->update((int) ($_POST['id'] ?? 0));
}

$products = $controller->list();

?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Danh sách sản phẩm</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="d-flex gap-3">
            <?php include __DIR__ . '/../src/views/layout/sidebar.php'; ?>

            <!-- Main Content -->
            <div style="width: 80%;">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header bg-primary text-white">
                                <h1 class="h3 mb-0"><i class="bi bi-box-seam"></i> Danh sách sản phẩm</h1>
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

                                <!-- Thanh tìm kiếm -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <form method="GET" action="" class="d-flex">
                                            <input type="text" name="search" class="form-control me-2"
                                                placeholder="Tìm kiếm sản phẩm..."
                                                value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                                            <button type="submit" class="btn btn-outline-primary">
                                                <i class="bi bi-search"></i> Tìm kiếm
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <!-- Nút thêm sản phẩm -->
                                        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal"
                                            data-bs-target="#addProductModal">
                                            <i class="bi bi-plus-circle"></i> Thêm sản phẩm
                                        </button>
                                        <!-- Nút nhập/xuất Excel -->
                                        <a href="import_excel.php" class="btn btn-warning me-2">
                                            <i class="bi bi-upload"></i> Nhập Excel
                                        </a>
                                        <a href="export_excel.php" class="btn btn-info">
                                            <i class="bi bi-download"></i> Xuất Excel
                                        </a>
                                    </div>
                                </div>

                                <!-- Bảng sản phẩm -->
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Số lượng</th>
                                                <th>Giá bán</th>
                                                <th>Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($products)): ?>
                                                <?php foreach ($products as $p): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($p['id']); ?></td>
                                                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                                                        <td><?php echo htmlspecialchars($p['quantity']); ?></td>
                                                        <td><?php echo htmlspecialchars(number_format((int) $p['price'])); ?> VND
                                                        </td>
                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-primary me-1 edit-product-btn"
                                                                data-bs-toggle="modal" data-bs-target="#editProductModal"
                                                                data-id="<?php echo htmlspecialchars($p['id']); ?>"
                                                                data-name="<?php echo htmlspecialchars($p['name']); ?>"
                                                                data-quantity="<?php echo htmlspecialchars($p['quantity']); ?>"
                                                                data-price="<?php echo htmlspecialchars($p['price']); ?>">
                                                                <i class="bi bi-pencil"></i> Sửa
                                                            </button>
                                                            <a href="delete_product.php?id=<?php echo htmlspecialchars($p['id']); ?>"
                                                                class="btn btn-sm btn-outline-danger"
                                                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                                                <i class="bi bi-trash"></i> Xóa
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">Không có sản phẩm nào
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'modal_add_product.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>