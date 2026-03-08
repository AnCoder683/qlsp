<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<h1>Products</h1>

<div class="card shadow-sm">

    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh Sách Sản Phẩm</h5>
        <a href="/products/create" class="btn btn-success btn-sm">
            + Thêm SP mới
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Mã SP</th>
                    <th>Hình ảnh</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Loại</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($products)): ?>

                <?php foreach ($products as $p): ?>

                <tr>

                    <td>
                        <strong><?php echo htmlspecialchars($p['id']); ?></strong>
                    </td>

                    <td>
                        <?php if (!empty($p['hinhanh'])): ?>

                            <img
                                src="/public/uploads/<?php echo htmlspecialchars($p['hinhanh']); ?>"
                                width="50"
                                height="50"
                                style="object-fit:cover;border-radius:5px;"
                            >

                        <?php else: ?>

                            <span class="text-muted small">
                                Chưa có ảnh
                            </span>

                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="/products/<?php echo $p['id']; ?>">
                            <?php echo htmlspecialchars($p['ten']); ?>
                        </a>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($p['loai']); ?>
                    </td>

                    <td class="text-danger fw-bold">
                        <?php echo number_format($p['giaban']); ?> đ
                    </td>

                    <td>
                        <?php echo $p['soluongtonhientai']; ?>
                        <?php echo htmlspecialchars($p['donvitinh'] ?? ''); ?>
                    </td>

                    <td>

                        <?php if ($p['trangthai'] == 1): ?>

                            <span class="badge bg-success">
                                Hiển thị
                            </span>

                        <?php else: ?>

                            <span class="badge bg-secondary">
                                Ẩn
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <a
                            href="/products/<?php echo $p['id']; ?>/edit"
                            class="btn btn-warning btn-sm"
                        >
                            Sửa
                        </a>

                        <a
                            href="/products/<?php echo $p['id']; ?>/delete"
                            class="btn btn-danger btn-sm"
                        >
                            Xóa
                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="text-center text-muted">
                        Không có sản phẩm nào.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>