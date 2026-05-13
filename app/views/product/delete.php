<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận xoá sản phẩm</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .warning-icon { font-size: 4rem; color: #dc3545; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg text-center p-4">
                <div class="card-body">
                    <div class="warning-icon mb-3">
                        <i class="bi bi-exclamation-octagon"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Xác nhận xoá?</h2>
                    <p class="text-muted mb-4">
                        Bạn có chắc chắn muốn xoá sản phẩm: <br>
                        <strong class="text-dark">"<?php echo htmlspecialchars($productToDelete->getName(), ENT_QUOTES, 'UTF-8'); ?>"</strong>?
                        <br>Hành động này không thể hoàn tác.
                    </p>

                    <!-- Form thực hiện xoá thực sự -->
                    <form method="POST">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg rounded-pill shadow-sm">
                                <i class="bi bi-trash"></i> Đồng ý xoá
                            </button>
                            <a href="/project1/Product/list" class="btn btn-light btn-lg rounded-pill border">
                                Hủy bỏ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>