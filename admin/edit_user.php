<?php
ob_start();  // Bật output buffering
include_once 'header.php';
require '../helpers/init_conn_db.php';

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Truy vấn để lấy thông tin người dùng
    $sql = "SELECT * FROM users WHERE user_id=?";
    $stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
}

if (isset($_POST['update_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Cập nhật thông tin người dùng
    $sql = "UPDATE users SET username=?, email=? WHERE user_id=?";
    $stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ssi', $username, $email, $user_id);
    mysqli_stmt_execute($stmt);

    // Chuyển hướng về trang quản lý người dùng
    header("Location: manage_users.php");
    exit();  // Đảm bảo script dừng lại sau khi chuyển hướng
}
?>

<div class="container">
    <h2 class="text-center">Chỉnh sửa thông tin tài khoản</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Tên người dùng</label>
            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" name="update_user" class="btn btn-success">Cập nhật</button>
    </form>
</div>

<?php include_once 'footer.php'; ?>
