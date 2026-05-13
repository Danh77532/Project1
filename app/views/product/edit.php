<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <!-- Thêm Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .card-header { border-top-left-radius: 15px !important; border-top-right-radius: 15px !important; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h3 class="mb-0">Cập nhật sản phẩm</h3>
                </div>
                <div class="card-body p-4">
                    
                    <form method="POST" action="/project1/Product/edit/<?php echo $product->getID(); ?>">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Tên sản phẩm:</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>" 
                                   required placeholder="Nhập tên sản phẩm">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Mô tả:</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" required placeholder="Mô tả chi tiết..."><?php 
                                echo htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8'); 
                            ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label fw-bold">Giá bán:</label>
                            <div class="input-group">
                                <span class="input-group-text">₫</span>
                                <input type="number" class="form-control" id="price" name="price" 
                                       value="<?php echo htmlspecialchars($product->getPrice(), ENT_QUOTES, 'UTF-8'); ?>" 
                                       required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Lưu thay đổi</button>
                            <a href="/project1/Product/list" class="btn btn-outline-secondary">
                                ← Quay lại danh sách
                            </a>
                        </div>

                    </form>

                </div>
            </div>
            <p class="text-center mt-3 text-muted small">Dự án quản lý sản phẩm v1.0</p>
        </div>
    </div>
</div>

<!-- Thêm Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>