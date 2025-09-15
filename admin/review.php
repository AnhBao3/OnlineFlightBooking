<?php include_once 'header.php'; 
require '../helpers/init_conn_db.php'; ?>

<style>
body {
    background-image: url('../assets/images/sky.jpg');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: 100% 100%;    
}

.checked {
    color: cornflowerblue;
}
h1 {
    font-weight: bold !important;
    font-family: 'Montserrat', sans-serif;
    margin-bottom: 20px;  
}

p.mail {
    font-family: 'product sans';  
    font-size: 38px;
}
p.ans {
    color: cornflowerblue;
    font-size: 18px;
}
p.quest {
    color: #4C53D3;
    font-size: 18px;
    font-weight: bold;
}

div.review-bag {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);  
    background: whitesmoke;
    padding: 30px !important;
}
</style>

<?php if (isset($_SESSION['adminId'])) { ?>
<main>
    <div class="container mt-4 mb-4">
        <h1 class="text-center mb-4 text-light" style="color: #6c757d !important; font-size:55px;">DANH SÁCH PHẢN HỒI</h1>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Email</th>
                    <th scope="col">Số sao</th>
                    <th scope="col">Ấn tượng đầu tiên của bạn khi vào trang web là gì?</th>
                    <th scope="col">Bạn tìm thấy AirTicket qua đâu?</th>
                    <th scope="col">Nếu có ý kiến gì về AirTicket hãy giúp chúng tôi biết nhé!</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = 'SELECT * FROM feedback ORDER BY feed_id DESC';
            $stmt = mysqli_stmt_init($conn);
            mysqli_stmt_prepare($stmt, $sql);                
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            while ($row = mysqli_fetch_assoc($result)) { 
                echo "
                <tr class='text-center'>
                    <td>".$row['feed_id']."</td>
                    <td><a href='send_mail.php?email=".$row['email']."'>".$row['email']."</a></td>
                    <td>".$row['rate']." sao</td>
                    <td>".$row['q1']."</td>
                    <td>".$row['q2']."</td>
                    <td>".(isset($row['q3']) ? $row['q3'] : 'Không có phản hồi')."</td>
                </tr>";
            }
            ?> 
            </tbody>
        </table>  
    </div>
</main>
<?php } ?>
<?php include_once 'footer.php'; ?>
