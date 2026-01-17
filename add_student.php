<?php
// 1. Nhúng file kết nối chuẩn PDO từ Bài 2
include 'db_connect.php';

$thong_bao = "";

// 2. Kiểm tra khi nhấn nút "Thêm mới"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ $_POST
    $fullname = $_POST['fullname'];
    $student_code = $_POST['student_code'];
    $email = $_POST['email'];

    try {
        // 3. Viết câu lệnh INSERT sử dụng Prepared Statement (:param)
        // Đảm bảo fullname và student_code đã được sửa đúng trong phpMyAdmin
        $sql = "INSERT INTO students (fullname, student_code, email) 
                VALUES (:fullname, :student_code, :email)";

        $stmt = $conn->prepare($sql);

        // 4. Thực thi lệnh
        $stmt->execute([
            ':fullname' => $fullname,
            ':student_code' => $student_code,
            ':email' => $email
        ]);

        // Thông báo thành công theo yêu cầu
        $thong_bao = "Thêm sinh viên thành công!";
    } catch (PDOException $e) {
        // Hiển thị lỗi nếu tên cột vẫn chưa khớp
        $thong_bao = "Lỗi: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 3 - Thêm sinh viên</title>
</head>
<body>
<h2>Thêm Sinh Viên Mới</h2>

<?php if ($thong_bao): ?>
    <p style="color: <?php echo (strpos($thong_bao, 'Lỗi') !== false) ? 'red' : 'green'; ?>; font-weight: bold;">
        <?php echo $thong_bao; ?>
    </p>
<?php endif; ?>

<form action="" method="POST">
    Họ tên: <br>
    <input type="text" name="fullname" required><br><br>

    Mã SV: <br>
    <input type="text" name="student_code" required><br><br>

    Email: <br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Thêm mới</button>
</form>
</body>
</html>