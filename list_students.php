<?php
// 1. Kết nối DB thông qua file đã tạo ở Bài 2
include 'db_connect.php';

try {
    // 2. Viết câu lệnh SELECT để lấy toàn bộ sinh viên
    $sql = "SELECT * FROM students";
    $stmt = $conn->prepare($sql);

    // 3. Thực thi và lấy dữ liệu về mảng sử dụng fetchAll
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn dữ liệu: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên - Lab 2</title>
    <style>
        /* CSS cơ bản để bảng trông "đẹp mắt" hơn */
        table { width: 80%; border-collapse: collapse; margin: 20px auto; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
        .btn { text-decoration: none; padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #f44336; color: white; }
    </style>
</head>
<body>

<h2 style="text-align: center;">DANH SÁCH SINH VIÊN</h2>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Mã SV</th>
        <th>Email</th>
        <th>Hành động</th> </tr>
    </thead>
    <tbody>
    <?php if (count($students) > 0): ?>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['fullname']); ?></td>
                <td><?php echo htmlspecialchars($s['student_code']); ?></td>
                <td><?php echo htmlspecialchars($s['email']); ?></td>
                <td>
                    <a href="#" class="btn btn-edit">Sửa</a>
                    <a href="#" class="btn btn-delete" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Chưa có sinh viên nào trong danh sách.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<div style="text-align: center;">
    <a href="add_student.php"> + Thêm sinh viên mới</a>
</div>

</body>
</html>