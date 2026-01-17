<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 1 - Phương thức GET</title>
</head>
<body>
<h2>Form Tìm Kiếm (GET)</h2>
<form action="" method="GET">
    <input type="text" name="keyword" placeholder="Nhập từ khóa cần tìm..." required>
    <button type="submit">Tìm kiếm</button>
</form>

<?php
// Kiểm tra nếu có tham số 'keyword' trên URL
if (isset($_GET['keyword'])) {
    $keyword = htmlspecialchars($_GET['keyword']);
    echo "<h3 style='color: blue;'>Bạn đang tìm kiếm từ khóa: $keyword</h3>";
}
?>

<hr>
<p><strong>Quan sát URL:</strong> Sau khi nhấn Tìm kiếm, hãy nhìn lên thanh địa chỉ của trình duyệt. Bạn sẽ thấy nó thay đổi thành: <code>.../form_get.php?keyword=nội_dung_bạn_nhập</code></p>
</body>
</html>