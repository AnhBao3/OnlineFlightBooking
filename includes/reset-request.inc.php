<?php

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_POST['reset-req-submit'])) {

    require '../helpers/init_conn_db.php';   
    $selector = bin2hex(random_bytes(8));
    $token = random_bytes(32);
    $port = $_SERVER['SERVER_PORT']; // Lấy cổng động
    $url = 'http://localhost:' . $port . '/create-new-pwd.php?selector=' . $selector . '&validator=' . bin2hex($token);
    $expires = date('U') + 1800;
    $user_email = $_POST['user_email'];

    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../reset-pwd.php?err=invalidemail');    
        exit();
    }    

    $sql = 'DELETE FROM PwdReset WHERE pwd_reset_email=?;';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) { 
        header('Location: ../reset-pwd.php?err=sqlerr');    
        exit();            
    } else {
        mysqli_stmt_bind_param($stmt, 's', $user_email);            
        mysqli_stmt_execute($stmt);
    }     

    $sql = 'INSERT INTO PwdReset (pwd_reset_email, pwd_reset_selector, pwd_reset_token, pwd_reset_expires) VALUES (?, ?, ?, ?);';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header('Location: ../reset-pwd.php?err=sqlerr');     
        exit();            
    } else {
        $token_hash = password_hash($token, PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt, 'ssss', $user_email, $selector, $token_hash, $expires);            
        mysqli_stmt_execute($stmt);
    } 

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    require_once "../vendor/autoload.php";
    include '../vendor/phpmailer/phpmailer/src/Exception.php';
    include '../vendor/phpmailer/phpmailer/src/PHPMailer.php';  

    try {     
        $mail = new PHPMailer(true);        
        $mail->isSMTP();
        $mail->SMTPDebug  = 1;  
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = "tls";
        $mail->Port       = 587;
        $mail->Host       = "smtp.gmail.com";
        $mail->Username   = 'tammai1899@gmail.com'; 
        $mail->Password   = 'bjam invu yuek erbp';
        $mail->isHTML(true);
        $mail->setFrom('test@gmail.com');
        $mail->addAddress($user_email);    
        $mail->Subject = "Reset mat khau - AirTicket";
        
        $content = "<p>Chúng tôi nhận được một yêu cầu reset mật khẩu cho tài khoản của bạn!</p>";
        $content .= '<br>Ấn vào đây để chỉnh reset mật khẩu cho tài khoản: </br>';
        $content .= '<a href="'.$url.'">'.$url.'</a></p>';                  

        $mail->msgHTML($content); 
        $mail->send();
        header('Location: ../reset-pwd.php?mail=success');       
    } 
    catch(Exception $e) {        
        error_log($e->getMessage()); 
        header('Location: ../reset-pwd.php?err=mailerr');      
    }
} else {
    header('Location: ../reset-pwd.php?');    
} 
