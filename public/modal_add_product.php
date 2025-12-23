<!-- Modal Thêm sản phẩm -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel"><i class="bi bi-plus-circle"></i> Thêm sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="productId" class="form-label">Mã sản phẩm (ID)</label>
                        <input type="number" class="form-control" id="productId" name="masp" min="1"
                            placeholder="Tự động nếu để trống">
                    </div>
                    <div class="mb-3">
                        <label for="productName" class="form-label">Tên sản phẩm</label>
                        <input type="text" class="form-control" id="productName" name="tensp" required>
                    </div>
                    <div class="mb-3">
                        <label for="productQuantity" class="form-label">Số lượng</label>
                        <input type="number" class="form-control" id="productQuantity" name="soluong" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="productPrice" class="form-label">Giá bán</label>
                        <input type="number" class="form-control" id="productPrice" name="gia" step="1" min="0"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="productNcc" class="form-label">Nhà cung cấp</label>
                        <select class="form-select" id="productNcc" name="mancc" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php if (!empty($nccList)):
                                foreach ($nccList as $ncc): ?>
                                    <option value="<?php echo $ncc['mancc']; ?>"><?php echo htmlspecialchars($ncc['tenncc']); ?>
                                    </option>
                                <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add_product" class="btn btn-primary">Thêm sản phẩm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa sản phẩm -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel"><i class="bi bi-pencil"></i> Sửa sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="update_product" value="1">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editProductId" class="form-label">Mã sản phẩm (ID)</label>
                        <input type="number" class="form-control" id="editProductId" name="masp" min="1" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Tên sản phẩm</label>
                        <input type="text" class="form-control" id="editProductName" name="tensp" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductQuantity" class="form-label">Số lượng</label>
                        <input type="number" class="form-control" id="editProductQuantity" name="soluong" min="0"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductPrice" class="form-label">Giá bán</label>
                        <input type="number" class="form-control" id="editProductPrice" name="gia" step="1" min="0"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductNcc" class="form-label">Nhà cung cấp</label>
                        <select class="form-select" id="editProductNcc" name="mancc" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php foreach ($nccList as $ncc): ?>
                                <option value="<?php echo $ncc['mancc']; ?>"><?php echo htmlspecialchars($ncc['tenncc']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="update_product" class="btn btn-primary">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editModal = document.getElementById('editProductModal');
        // When the modal is shown, populate fields from the triggering button's data attributes
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var masp = button.getAttribute('data-masp') || '';
            var tensp = button.getAttribute('data-tensp') || '';
            var soluong = button.getAttribute('data-soluong') || '';
            var gia = button.getAttribute('data-gia') || '';
            var mancc = button.getAttribute('data-mancc') || '';

            editModal.querySelector('input[name="masp"]').value = masp;
            editModal.querySelector('input[name="tensp"]').value = tensp;
            editModal.querySelector('input[name="soluong"]').value = soluong;
            editModal.querySelector('input[name="gia"]').value = gia;
            var nccSelect = editModal.querySelector('select[name="mancc"]');
            if (nccSelect) nccSelect.value = mancc;
        });
    });
</script>