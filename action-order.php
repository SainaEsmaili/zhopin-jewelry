<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/actionorder.css">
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
        <div class=" p-slider">
                <a href="index.php"> بازگشت </a>          
        </div>

        <div class="containerorder">
    <?php
    if(!(isset($_SESSION["state_login"])&&$_SESSION["state_login"]==true)){
    ?>
    <script>
        location.replace("index.php");
    </script>

    <?php
    }
     $pro_code=$_POST['pro_code'];
        $pro_name=$_POST['pro_name'];
        $pro_qty=$_POST['pro_qty'];
        $pro_price=$_POST['pro_price'];
        $total_price=$_POST['total_price'];
        $mobile=$_POST['mobile'];
        $email=$_POST['email'];
        $realname=$_POST['realname']; 
        $address=$_POST['address'];
        $username=$_SESSION['username'];
        $link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());

    $q="INSERT INTO orders
    (id,username,orderdate,pro_code,pro_qty,pro_price,mobile,address,trackcode,state) VALUES ('0','$username','".date('y-m-d')."','$pro_code','$pro_qty','$pro_price','$mobile','$address','000000000000000000000000','0')";
    if(mysqli_query($link,$q)===true){
       echo("<p>کاربر گرامی اقا/خانم $realname </p>") ;
       echo("<p>محصول $pro_name با کد$pro_code به تعداد$pro_qty با قیمت پایه $pro_price تومان سفارش داده اید</p>") ;
       echo("<p>پس از بررسی سفارش با شما تماس گرفته خواهد شد</p>") ;
       echo("<p>محصول خریداری شده از طریق پست جمهوری اسلامی ایران طبق ادرس درج شده ارسال خواهد شد</p>") ;
       echo("<p>اطمینان حاصل کنید سپس مبلغ کالا را طبق فاکتور ارایه شده به مامور پست تحویل دهید</p>") ;
        $query="UPDATE p SET pro_qty=pro_qty-$pro_qty WHERE pro_code='$pro_code'";
        mysqli_query($link,$query);
    }
    mysqli_close($link);
    ?>
    </div>
</body>
</html>