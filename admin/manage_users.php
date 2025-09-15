<?php include_once 'header.php'; 
require '../helpers/init_conn_db.php'; ?>

<style>
body {
    background-image: url('../assets/images/sky.jpg');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: 100% 100%;    
}

h1 {
    font-weight: bold !important;
    font-family: 'Montserrat', sans-serif;
    margin-bottom: 20px;  
}

table th, table td {
    text-align: center;
}
</style>

<?php if (isset($_SESSION['adminId'])) { ?>
<main>
    <div class="container mt-4 mb-4">
        <h1 class="text-center mb-4 text-light" style="color: #6c757d !important; font-size:55px;">QUẢN LÝ TÀI KHOẢN KHÁCH HÀNG</h1>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = 'SELECT * FROM users ORDER BY user_id DESC';
            $stmt = mysqli_stmt_init($conn);
            mysqli_stmt_prepare($stmt, $sql);                
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            while ($row = mysqli_fetch_assoc($result)) { 
                echo "
                <tr>
                    <td>".$row['user_id']."</td>
                    <td>".$row['username']."</td>
                    <td>".$row['email']."</td>
                    <td>
                        <a href='edit_user.php?user_id=".$row['user_id']."' class='btn btn-primary'>Chỉnh sửa</a>
                        <a href='delete_user.php?user_id=".$row['user_id']."' class='btn btn-danger' onclick='return confirm(\"Bạn có chắc muốn xóa tài khoản này?\")'>Xóa</a>
                    </td>
                </tr>";
            }
            ?> 
            </tbody>
        </table>  
    </div>
</main>
<?php } ?>
<?php include_once 'footer.php'; ?>
