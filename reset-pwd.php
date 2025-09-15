<?php include_once 'helpers/helper.php'; ?>

<?php subview('header.php'); ?>
<link rel="stylesheet" href="assets/css/login.css">
<style>
@font-face {
  font-family: 'product sans';
  src: url('assets/css/Product Sans Bold.ttf');
}
h1{
	font-family: 'Montserrat', sans-serif;
	font-size:48px !important;
    font-weight: bold;
	margin-top:20px;
	text-align:center;
}
body {
  background: #bdc3c7;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #2c3e50, #bdc3c7);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #2c3e50, #001F3F);

}
.login-form {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);  
    border-radius: 10px;
}

</style>
<div class="flex-container" style="padding: 40px 0 150px  0;">
    <div class="login-form mt-5" style="height: 350px; padding: 40px 0 150px  0;" >
        <h1 class="text-center text-secondary mb-4">Đổi mật khẩu</h1>
        <div class="alert text-center alert-info mb-0" 
            style="margin-left: 60px; margin-right:60px;" role="alert">   
            Nhập email để được gửi mã reset password.
        </div>
        <form method="POST" action="includes/reset-request.inc.php">            
            <div class="flex-container">             
                <div>
                    <i class="fa fa-envelope text-primary"></i>
                </div>
                <div>
                    <input type="text" name="user_email" 
                        placeholder="Nhập email" class="form-input" required>
                </div>
            </div>
            <div class="submit">
            <button name="reset-req-submit" type="submit" class="button">
                Gửi</button>                    
            </div>
        </form>                          
    </div>
</div>
<?php
if(isset($_GET['err']) || isset($_GET['mail'])) {
    if(isset($_GET['err'])) {
        if($_GET['err'] === 'invalidemail') {
            echo '<script>alert("email không hợp lệ");</script>';
        } else if($_GET['err'] === 'sqlerr') {
            echo '<script>alert("An error occurred");</script>';        
        } else if($_GET['err'] === 'mailerr') {
            echo '<script>alert("An error occurred");</script>';        
        }
    } 
    if(isset($_GET['mail']) && $_GET['mail'] === 'success') {
        echo '<script>alert("Gửi email thành công");</script>';        
    }
} 
?>
<?php subview('footer.php'); ?>
