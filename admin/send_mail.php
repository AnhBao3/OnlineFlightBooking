<?php
ob_start();  // Bắt đầu bộ đệm đầu ra

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';  
require '../helpers/init_conn_db.php';
include_once 'header.php'; 

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        echo "Email không tồn tại trong hệ thống.";
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject = $_POST['subject'];
            $body = $_POST['body'];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';  
                $mail->SMTPAuth = true;                                   
                $mail->Username   = 'tammai1899@gmail.com'; 
                $mail->Password   = 'bjam invu yuek erbp'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
                $mail->Port = 587;                                        

                $mail->setFrom('tammai1899@gmail.com', 'Gia Bao');
                $mail->addAddress($email);

                $mail->isHTML(true);                                  
                $mail->Subject = $subject;
                $mail->Body    = $body;

                $mail->send();
                echo "Gửi phản hồi thành công";

                // Chuyển hướng sau khi gửi thành công
                header("Location: review.php");
                exit;
            } catch (Exception $e) {
                echo "Email không thể gửi được. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            ?>
            <div class="container mt-4">
                <h1 class="text-center">Gửi Email</h1>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="subject">Tiêu đề email:</label>
                        <input type="text" name="subject" id="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="body">Nội dung email:</label>
                        <textarea name="body" id="body" class="form-control" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Gửi email</button>
                </form>
            </div>
            <?php
        }
    }
} else {
    echo "Không có email được cung cấp.";
}

include_once 'footer.php'; 

ob_end_flush();  // Đẩy nội dung ra trình duyệt
?>
