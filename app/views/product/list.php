<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm - Grid Mode</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
        }
        .price-tag {
            font-size: 1.25rem;
            font-weight: bold;
            color: #dc3545;
        }
        .description-text {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 4.5rem; /* Giữ các card đều nhau */
        }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-0">Cửa hàng sản phẩm</h1>
            <p class="text-muted">Khám phá danh mục hàng hóa của chúng tôi</p>
        </div>
        <a href="/project1/Product/add" class="btn btn-primary px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Thêm sản phẩm
        </a>
    </div>

    <!-- Grid Hệ thống -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card product-card shadow-sm h-100">
                    <!-- Placeholder cho ảnh sản phẩm -->
                    <div class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 180px;">
                        <i class="bi bi-image text-secondary display-4"></i>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark text-truncate">
                            <?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>
                        </h5>
                        
                        <p class="card-text text-muted small description-text">
                            <?php echo htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        
                        <div class="mt-auto">
                            <hr class="my-3 opacity-10">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-tag">
                                    <?php echo number_format($product->getPrice(), 0, ',', '.'); ?> ₫
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer card chứa nút thao tác -->
                    <div class="card-footer bg-transparent border-0 pb-3 pt-0">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="/project1/Product/edit/<?php echo $product->getID(); ?>" 
                                   class="btn btn-outline-warning w-100 btn-sm">
                                    <i class="bi bi-pencil me-1"></i>Sửa
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="/project1/Product/delete/<?php echo $product->getID(); ?>" 
                                   class="btn btn-outline-danger w-100 btn-sm"
                                   onclick="return confirm('Xóa sản phẩm này?');">
                                    <i class="bi bi-trash me-1"></i>Xóa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-info py-5 shadow-sm">
                    <i class="bi bi-box2 fs-1 d-block mb-3"></i>
                    <h4>Kho hàng trống!</h4>
                    <p>Hãy bắt đầu bằng cách thêm sản phẩm đầu tiên của bạn.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>