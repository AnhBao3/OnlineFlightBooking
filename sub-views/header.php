<?php
session_start();
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link href='//fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://kit.fontawesome.com/44f557ccce.js"></script>
        <style>
            /* Styling for the header */
            .navbar {
                background-color: #2c2c2c;
                font-family: 'Open Sans', sans-serif;
                padding: 15px 50px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            .navbar-brand {
                font-weight: bold;
                color: white;
                font-size: 28px;
            }
            .navbar-nav .nav-link {
                color: white;
                font-size: 18px;
                margin-right: 20px;
                transition: color 0.3s ease;
            }
            .navbar-nav .nav-link:hover {
                color: #ffcc00;
            }
            .nav-item h5 {
                color: white;
                font-weight: bold;
                margin: 0;
            }
            .user-info {
                color: white;
                font-weight: bold;
            }
            .language-switcher, .btn-login {
                font-weight: bold;
                color: white;
                background-color: transparent;
                border: 1px solid white;
                padding: 8px 15px;
                margin-left: 15px;
                font-size: 14px;
                cursor: pointer;
                transition: background-color 0.3s ease, color 0.3s ease;
            }
            .language-switcher:hover, .btn-login:hover {
                color: #ff6600;
                background-color: #ff6600;
            }
            .navbar-nav .fa {
                margin-right: 10px;
            }
            /* Custom dropdown style */
            .dropdown-menu {
                background-color: #ff6600;
                border: none;
            }
            .dropdown-item {
                color: white;
                transition: background-color 0.3s ease;
            }
            .dropdown-item:hover {
                background-color: #ffcc00;
                color: #003366;
            }
        </style>
        <title>AirTicket</title>         
    </head>
<body>        
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="index.php">AirTicket.com <img /></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">                                   
                <li class="nav-item">
                    <a class="nav-link" href="my_flights.php"><i class="fa fa-ticket"></i> Chuyến bay của tôi</a>
                </li>   
                <li class="nav-item">
                    <a class="nav-link" href="ticket.php"><i class="fa fa-passport"></i> E-Ticket</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link"  href="feedback.php"><i class="fa fa-suitcase"></i> Phản hồi dịch vụ</a>
                </li>                                                           
            </ul>        

            <?php if(isset($_SESSION['userId'])) { ?>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item" style="
    align-content: center;">
                        <h5 class="user-info">
                            <i class="ml-1 fa fa-user"></i> 
                            <?php echo $_SESSION['userUid']; ?>
                        </h5>
                    </li>
                    <li class="nav-item ml-3">
                        <form action="includes/logout.inc.php" method="POST" style="background:#2c2c2c;
    padding: 0px;
    border-bottom-right-radius: 0px;
    border-bottom-left-radius: 0px;">
                            <button class="btn btn-login" type="submit" style="color: rgba(255, 255, 255, .5);">Đăng xuất</button>
                        </form>
                    </li>                       
                </ul>
            <?php } else { ?>
                <div class="dropdown ml-auto">
                    <button class="btn btn-login dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="    color: rgba(255, 255, 255, .75);">
                        Đăng nhập
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="login.php">Khách hàng</a> 
                        <a class="dropdown-item" href="admin/login.php">Admin</a>
                    </div>
                </div>
            <?php } ?>
                </div>
    </nav>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
