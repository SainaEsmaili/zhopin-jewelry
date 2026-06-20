<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="css/carts.css">
     <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
      <header>
            <div class="container header">
                <div class="header-start">
                    <img src="image/logo remove.png" alt="">
                    <h1>ژوپین</h1>

                </div>
                <div class="header-center">
                <div class="hamburger-menu"></div>
                    <a href="index.php">خانه</a>
                    <a href="products.php">محصولات</a>
                    <a href="#footer">درباره ما</a>
<a href="contact.php">ارتباط با ما</a>                    <?php
                    if(isset($_SESSION["state_login"])&& $_SESSION["state_login"]===true && $_SESSION["user_type"]=="admin"){
                        ?>
                         <a href="admin-products">مدیریت محصولات</a>
                        <?php
                       
                    }
                    ?>
                </div>

                <div class="header-end">
                    <a href="login.php">
                    <img src="image/account.jpg" alt="" >
                    </a>
                    <a href="#">
                     <img src="image/buy.jpg" alt="">
                        </a>
                    <a href="#">
                   <img src="image/search.jpg" alt="">

                    </a>
                 </div>

            </div>
            </header>
            <?php

$realname = $_POST['realname'];
$username = $_POST['username'];
$email = $_POST['email'];
$message = $_POST['message'];
$link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());
mysqli_query($link,
"INSERT INTO opinion(username,realname,email,message)
VALUES('$username','$realname','$email','$message')");
 
?>
<div class="main">
    <?php
    echo "<h2>پیام شما دریافت شد</h2>";

echo "نام: " . $realname . "<br><br>";
echo "ایمیل: " . $email . "<br><br>";
echo "پیام: " . $message;

    ?>
</div>
</body>
</html>