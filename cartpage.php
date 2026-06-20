<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
    <?php
     $link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());
    $pro_code=0;
    if(isset($_GET["id"]))
    $pro_code=$_GET["id"];
if(!(isset($_SESSION["state_login"])&&$_SESSION["state_login"]==true)){
    ?>
    <br>
    <p>برای خرید محصول پستی انتخاب شده باید وارد سایت شوید</p>
    <br>
    <p>در صورتی که عضو هستید برای ورود <a href="login.php">اینجا </a>کلیک کنید</p>
    <p>در صورتی که عضو نیستبد برای ثبت نام  <a href="signup.php">اینجا</a>کلیک کنید</p>
    <?php
    }
    $query="SELECT*FROM p WHERE pro_code='$pro_code'";
    $result=mysqli_query($link,$query);
    ?>
    <form action="action_order.php" method="post" id="form1" name="form1">
     
    <table>
         <tr>
                <td>کد کالا <span>*</span></td>
                <td> <input type="text" id="pro_code" name="pro_code" value="<?php echo($pro_code); ?>" readonly/></td>
         </tr>
         <tr>
                <td>نام کالا <span>*</span></td>
                <td> <input type="text" id="pro_name" name="pro_name" value="<?php echo($row ['pro_name']); ?>" readonly/></td>
         </tr>
        <tr>
            <td>تعداد کالای درخواستی<span>*</span></td>
            <td> <input type="text" id="pro_qty" name="pro_qty" ondrag=""></td>
          </tr>
        <tr>
             <td>قیمت واحد کالا <span>*</span></td>
             <td> <input type="text" id="pro_price" name="pro_price" value="<?php echo($row['pro_price']); ?>" readonly/> تومان</td>
        </tr>
        <tr>
            <td>مبلغ قابل پرداخت</td>
            <td></td>
        </tr>
    </table>
    
    </form>

    <!-- <div class="container">
     <div class="right">
        <div class="top">
            <a href="choise.html">《</a>          
        </div>

        <div class="center">
             <h4> یاقوت کبود</h4>
               <input type="text" placeholder="نام و نام خانوادگی">
               <input type="text" placeholder="شماره تلفن">
               <input type="text" placeholder="ادرس کامل">
               <input type="text" placeholder="کد پستی">
               <input type="text" placeholder="کد تخفیف">
               <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
        </div>

        <div class="bottom">
            <button>ثبت سفارش</button>
        </div>
     </div>
     <div class="left">
        <img src="./image/p2p.jpg" alt="">
     </div>
    </div> -->
</body>
</html>