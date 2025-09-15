<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); ?>
<link rel="stylesheet" href="assets/css/form.css">
<style>
    .rating {
        display: inline-block;
        position: relative;
        height: 50px;
        line-height: 50px;
        font-size: 50px;
    }
    .rating label {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        cursor: pointer;
    }
    .rating label:last-child {
        position: static;
    }
    .rating label:nth-child(1) { z-index: 5; }
    .rating label:nth-child(2) { z-index: 4; }
    .rating label:nth-child(3) { z-index: 3; }
    .rating label:nth-child(4) { z-index: 2; }
    .rating label:nth-child(5) { z-index: 1; }
    .rating label input {
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
    }
    .rating label .icon {
        float: left;
        color: transparent;
    }
    .rating label:last-child .icon { color: #000; }
    .rating:not(:hover) label input:checked ~ .icon,
    .rating:hover label:hover input ~ .icon { color: gold; }
    .rating label input:focus:not(:checked) ~ .icon:last-child { 
        color: #000; 
        text-shadow: 0 0 5px #09f; 
    }
    body {
        background: linear-gradient(to right, #2c3e50, #001F3F);
    }
    @font-face {
        font-family: 'product sans';
        src: url('assets/css/Product Sans Bold.ttf');
    }
    h1 {
        font-size: 50px !important;
        margin-top: 20px;  
        margin-bottom: 20px;
        font-family: 'Montserrat', sans-serif;
        font-weight: bold;
        text-align: center;
        color: white;
    }
    textarea {
        color: cornflowerblue !important;
        border: 3px solid #31B0D5 !important;
        background-color: whitesmoke !important;
        font-weight: bold !important;
    }
    textarea:focus, *:focus {
        outline: none !important;
    }
    input {
        border: none;
        border-bottom: 2px solid #31B0D5;      
        color: cornflowerblue !important;
        border-radius: 0px !important;
        font-weight: bold !important;
    }
    label {
        color: #79BAEC !important;
        font-size: 19px;
    }
    div.form-group label {
        color: cornflowerblue !important;
        font-weight: bold;
    }
    div.rating label {
        font-size: 40px !important;
    }
    .input-group {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .form-box {
        padding: 40px;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); 
        border-radius: 10px; 
    }
    button[name="feed_but"] {
    padding: 10px 20px;
    font-size: 1.2rem;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

button[name="feed_but"]:hover {
    background-color: #0056b3;
}

</style>

<main style="padding: 50px 0px 50px 0px;">
<?php
if(isset($_GET['error'])) {
    if($_GET['error'] === 'invalidemail') {
        echo '<script>alert("Invalid email")</script>';
    } else if($_GET['error'] === 'sqlerror') {
        echo "<script>alert('Database error')</script>";
    } else if($_GET['error'] === 'success') {
        echo "<script>alert('Cảm ơn bạn đã gửi phản hồi!')</script>";
    } 
}
?>
<div class="container mb-4">
    <h1> <i class="far fa-comment-alt"></i> PHẢN HỒI</h1>
    <div class="row justify-content-center">
        <div class="col-md-6 bg-light form-box">
            <form action="includes/feedback.inc.php" method="POST">
                <div class="row justify-content-center">  
                    <div class="col-12 ">              
                        <div class="input-group">
                            <label for="user_id">Email</label>
                            <input type="text" name="email" id="user_id" required>
                        </div>              
                    </div>                      
                    <div class="col-12 mt-4">
                        <div class="form-group">         
                            <label for="exampleFormControlTextarea1">Ấn tượng đầu tiên của bạn khi vào trang web là gì?</label>     
                            <textarea class="form-control" id="exampleFormControlTextarea1" name="1" rows="3" required></textarea>
                        </div>                
                    </div>             
                    <div class="col-12 mt-4">
                        <div class="form-group">         
                            <select class="mt-4" name="2" style="border: 0px; border-bottom: 2px solid #31B0D5; background-color: whitesmoke !important; font-weight: bold !important;color :cornflowerblue !important; width:100%" required>
                                <option selected disabled>Bạn tìm thấy AirTicket qua đâu?</option>
                                <option>Google search</option>
                                <option>Mạng xã hội</option>
                                <option>Bạn bè</option>
                                <option>Khác...</option>
                            </select> 
                        </div>                
                    </div>                   
                    <div class="col-12 mt-4">
                        <div class="form-group">         
                            <label for="feedback_comment">Nếu có ý kiến gì về AirTicket hãy giúp chúng tôi biết nhé!</label>     
                            <textarea class="form-control" id="feedback_comment" name="feedback_comment" rows="3" required></textarea>
                        </div>                
                    </div>          
                </div>  
                <div class="row">
                    <div class="rating ml-3">  
                        <label>
                            <input type="radio" name="stars" value="1" required />
                            <span class="icon">★</span>
                        </label>
                        <label>
                            <input type="radio" name="stars" value="2" required />
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                        </label>
                        <label>
                            <input type="radio" name="stars" value="3" required />
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                        </label>
                        <label>
                            <input type="radio" name="stars" value="4" required />
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                        </label>
                        <label>
                            <input type="radio" name="stars" value="5" required />
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                            <span class="icon">★</span>
                        </label>
                    </div>
                </div>
                <div class="row">
                <div class="col text-center">
    <button name="feed_but" type="submit" class="btn btn-primary mt-3">
        Gửi phản hồi <i class="fa fa-lg fa-arrow-right"></i>  
    </button>
</div>

                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('.input-group input').focus(function(){
            me = $(this);
            $("label[for='"+me.attr('id')+"']").addClass("animate-label");
        });
        $('.input-group input').blur(function(){
            me = $(this);
            if (me.val() == ""){
                $("label[for='"+me.attr('id')+"']").removeClass("animate-label");
            }
        });
    });
</script>
</main>
<footer>
<?php subview('footer.php'); ?> 
</footer>
