<?php
session_start();

// 1. Khởi tạo giỏ hàng nếu chưa tồn tại
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 2. Xử lý khi bấm nút "Thêm vào giỏ"
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    // Thêm ID sản phẩm vào mảng session
    $_SESSION['cart'][] = $id;

    // Chuyển hướng lại trang cart.php để tránh việc F5 tự động thêm lại hàng
    header("Location: cart.php");
    exit();
}

// 3. Xử lý nút "Xóa giỏ hàng" (để bạn dễ test lại từ đầu)
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// Giả sử danh sách sản phẩm (Hardcode)
$products = [
    1 => ['name' => 'iPhone 15', 'price' => 2000],
    2 => ['name' => 'Samsung S24', 'price' => 1800],
    3 => ['name' => 'Xiaomi 14', 'price' => 1200]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thử thách Giỏ hàng</title>
</head>
<body>
<h2>Danh sách Sản phẩm</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($products as $id => $info): ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $info['name']; ?></td>
            <td><?php echo $info['price']; ?>$</td>
            <td><a href="cart.php?add=<?php echo $id; ?>">Thêm vào giỏ</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<hr>

<h2>Giỏ hàng của bạn (Session Array)</h2>
<?php if (empty($_SESSION['cart'])): ?>
    <p>Giỏ hàng đang trống.</p>
<?php else: ?>
    <ul>
        <?php
        foreach ($_SESSION['cart'] as $productId) {
            // Hiển thị tên sản phẩm dựa trên ID trong mảng session
            echo "<li>Sản phẩm ID: " . $productId . " - " . $products[$productId]['name'] . "</li>";
        }
        ?>
    </ul>
    <a href="cart.php?clear=1">Xóa sạch giỏ hàng</a>
<?php endif; ?>

<p><a href="dashboard.php">Quay lại Dashboard</a></p>
</body>
</html>