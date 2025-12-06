<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="product1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <header>
        <a class="logo">LOGO</a>
        <nav>
            <ul class="nav_link">
                <li><a href="#">Home</a></li>
                <li><a href="#">nav2</a></li>
                <li><a href="#">nav3</a></li>
                <li><a href="help.html">Hỗ trợ</a></li>
                <li><a href="#">nav5</a></li>
            </ul>
        </nav>
        <div>
            <form method="POST" action="">
                <input type="text" name="search" id="search-input" placeholder="Tìm kiếm sản phẩm..." />
                <button type="submit" id="search-btn">Tìm kiếm</button>
            </form>
            <a class="cta" href=""><button>Đăng nhập</button></a>
            <a href="#" class="abc"><i class='bx bx-cart-add'></i></a>
        </div>
    </header>

    <main>
        <h2>Giỏ Hàng</h2>
        
        <?php
        // Mảng sản phẩm mẫu
        $products = [
            ["name" => "Đắc nhẫn tâm", "price" => "193.500 VND", "img" => "/d340edda2b0eacb7ddc47537cddb5e08.jpg"],
            ["name" => "Ai rồi cũng sẽ bình yên", "price" => "43.500 VND", "img" => "/sach-ai-roi-cung-se-binh-yen (1).jpg"],
            ["name" => "Lữ khách ven đường", "price" => "74.500 VND", "img" => "/lữ khách ven đường.jpg"],
            ["name" => "Lén nhặt truyện đời", "price" => "113.500 VND", "img" => "/lén nhặt truyện đời.jpg"],
            ["name" => "Tư duy phản biện", "price" => "55.500 VND", "img" => "/tư duy phản biện.jpg"],
        ];

        // Xử lý tìm kiếm
        if (isset($_POST['search'])) {
            $searchTerm = strtolower(trim($_POST['search']));
            $filteredProducts = array_filter($products, function($product) use ($searchTerm) {
                return strpos(strtolower($product['name']), $searchTerm) !== false;
            });
        } else {
            $filteredProducts = $products; // Hiển thị tất cả nếu không tìm kiếm
        }
        ?>

        <div class="cart-items">
            <?php foreach ($filteredProducts as $product): ?>
            <div class="cart-item">
                <img src="<?php echo $product['img']; ?>" alt="<?php echo $product['name']; ?>">
                <div class="item-details">
                    <p><?php echo $product['name']; ?></p>
                    <p><?php echo $product['price']; ?></p>
                    <button class="remove-btn">Xóa</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-section">
            <font>Các sản phẩm</font>
            <ul>
                <li>Thể loại</li>
                <li>ABC</li>
                <li>Liên hệ</li>
                <li>Sách mới</li>
                <li>Phụ kiện</li>
                <li>Thẻ quà tặng</li>
            </ul>
        </div>
        <!-- Additional footer sections here -->
    </footer>

    <script src="product.js"></script>
</body>
</html>
