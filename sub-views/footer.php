<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/44f557ccce.js"></script>
    <style>
        .footer-container {
            background-color: #166987;
            color: #fff;
            padding: 10px 10px;
            font-family: 'Open Sans', sans-serif;
            height: auto;
        }

        .footer-section {
            flex: 1;
            min-width: 220px;
            margin: 20px;
        }

        .footer-title {
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .footer-text {
            font-size: 16px;
            font-weight: 400;
            line-height: 1.6;
            margin: 5px 0;
        }

        .phone-number {
            font-size: 20px;
            font-weight: bold;
            color: #dcaa30;
            margin: 10px 0;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .footer-links a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            margin: 5px 0;
        }

        .footer-links a:hover {
            color: #dcaa30;
        }

        .social-icons {
            display: flex;
            margin-top: 15px;
        }

        .social-icons svg {
            font-size: 28px;
            margin-right: 20px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .social-icons svg:hover {
            color: #ff6600;
        }
    </style>
    <title>Footer</title>
</head>
<body>
    <footer class="footer-container">
        <div class="row">
            <div class="col-md-3 footer-section">
                <h1 class="footer-title">AirTicket.com</h1>
            </div>
            <div class="col-md-3 footer-section">
                <p class="footer-text">Bạn cần hỗ trợ</p>
                <p class="phone-number">088 808 7856</p>
                <p class="footer-text">Địa chỉ: Phường Bến Thành, Quận 1, Hồ Chí Minh</p>
                <p class="footer-text">Email: tammai1899@gmail.com</p>
                <!-- <div class="social-icons" style="margin: 10px;">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div> -->
            </div>
            <div class="col-md-3 footer-section">
                <p class="footer-text"><strong>Dịch vụ</strong></p>
                <div class="footer-links">
                    <a href="#">Trang chủ</a>
                    <a href="#">Giới thiệu</a>
                    <a href="#">Liên hệ phản hồi</a>
                </div>
            </div>
            <div class="col-md-3 footer-section">
                <p class="footer-text"><strong>Hỗ trợ khách hàng</strong></p>
                <div class="footer-links">
                    <a href="#">Trang chủ</a>
                    <a href="#">Giới thiệu</a>
                </div>
            </div>
        </div>
        <p class="text-light text-center">&copy; <?php echo date('Y');?> - AirTicket</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
