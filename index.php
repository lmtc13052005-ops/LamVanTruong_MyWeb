
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LVT Mobile Store - Cửa hàng công nghệ</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
        }

        .navbar {
            background-color: #142850;
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
            font-size: 24px;
        }

        .hero {
            background: linear-gradient(135deg, #142850, #27496d);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            font-weight: bold;
        }

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 18px #0002;
        }

        .product-card img {
            height: 200px;
            object-fit: contain;
            padding: 15px;
            background: white;
        }

        footer {
            background-color: #142850;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<!-- Header và Menu -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">LVT MOBILE STORE</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#products">Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Liên hệ</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Banner -->
<section class="hero">
    <div class="container">
        <h1>CHÀO MỪNG ĐẾN VỚI LVT MOBILE STORE</h1>
        <p class="lead mt-3">
            Chuyên cung cấp điện thoại, laptop và phụ kiện công nghệ chính hãng.
        </p>
        <a href="#products" class="btn btn-warning mt-3">
            Khám phá sản phẩm
        </a>
    </div>
</section>

<!-- Giới thiệu -->
<section class="container text-center my-5">
    <h2>Giới thiệu cửa hàng</h2>
    <p>
        LVT Mobile Store là cửa hàng kinh doanh các sản phẩm công nghệ
        như điện thoại, laptop, tai nghe và phụ kiện điện tử.
        Chúng tôi mong muốn mang đến những sản phẩm chất lượng
        với giá cả hợp lý cho khách hàng.
    </p>
</section>

<!-- Danh sách sản phẩm -->
<section class="container my-5" id="products">
    <h2 class="text-center mb-4">SẢN PHẨM NỔI BẬT</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card product-card">
                <img src="https://placehold.co/400x250?text=iPhone"
                     class="card-img-top" alt="Điện thoại">
                <div class="card-body text-center">
                    <h5>Điện thoại thông minh</h5>
                    <p>Thiết kế hiện đại, hiệu năng mạnh mẽ.</p>
                    <a href="#contact" class="btn btn-primary">Tìm hiểu thêm</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card product-card">
                <img src="https://placehold.co/400x250?text=Laptop"
                     class="card-img-top" alt="Laptop">
                <div class="card-body text-center">
                    <h5>Laptop</h5>
                    <p>Phù hợp cho học tập, làm việc và giải trí.</p>
                    <a href="#contact" class="btn btn-primary">Tìm hiểu thêm</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card product-card">
                <img src="https://placehold.co/400x250?text=Headphones"
                     class="card-img-top" alt="Tai nghe">
                <div class="card-body text-center">
                    <h5>Tai nghe công nghệ</h5>
                    <p>Âm thanh sống động, thiết kế tiện lợi.</p>
                    <a href="#contact" class="btn btn-primary">Tìm hiểu thêm</a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer id="contact">
    <p class="mb-1">© 2026 LVT Mobile Store</p>
    <p class="mb-0">Sinh viên thực hiện: Lâm Văn Trường</p>
    <p class="mb-0">Website kinh doanh điện thoại và phụ kiện công nghệ</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
