<?php
    session_start();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $products = [
        ['id' => 1, 'name' => 'Sản phẩm A', 'price' => 100000],
        ['id' => 2, 'name' => 'Sản phẩm B', 'price' => 200000],
        ['id' => 3, 'name' => 'Sản phẩm C', 'price' => 150000],
        ['id' => 4, 'name' => 'Sản phẩm D', 'price' => 300000],
    ];

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
        $product_id = (int)$_POST['product_id'];
        if (!in_array($product_id, $_SESSION['cart'])) {
            $_SESSION['cart'][] = $product_id;
        }
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng Đơn Giản</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        body {
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        h1, h2 {
            text-align: center;
            color: #333;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .product {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            background: #f9f9f9;
        }

        .product h3 {
            margin: 0 0 10px;
        }

        .product p {
            margin: 0 0 15px;
            color: #666;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
        }

        .cart {
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .cart ul {
            list-style: none;
            padding: 0;
        }

        .cart li {
            background: #f0f0f0;
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Danh Sách Sản Phẩm</h2>
        <div class="products">
            <?php foreach ($products as $product): ?>
                <div class="product">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p>Giá: <?php echo number_format($product['price']); ?> VND</p>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" name="add">Thêm vào giỏ</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart">
            <h2>Giỏ Hàng Của Bạn</h2>
            <?php if (empty($_SESSION['cart'])): ?>
                <p>Giỏ hàng trống.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($_SESSION['cart'] as $id): ?>
                        <?php
                        // Tìm tên sản phẩm từ ID
                        $product_name = 'Sản phẩm không tìm thấy';
                        foreach ($products as $p) {
                            if ($p['id'] == $id) {
                                $product_name = $p['name'];
                                break;
                            }
                        }
                        ?>
                        <li>ID: <?php echo $id; ?> - <?php echo htmlspecialchars($product_name); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>