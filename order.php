<?php
session_start();
?>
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
    <p>در صورتی که عضو هستید برای ورود <a class="aa" href="login.php">اینجا </a>کلیک کنید</p>
    <p>در صورتی که عضو نیستبد برای ثبت نام  <a class="aa" href="signup.php">اینجا</a>کلیک کنید</p>
    <br>
    <?php
    exit();
    }
    $query="SELECT*FROM p WHERE pro_code='$pro_code'";
    $result=mysqli_query($link,$query);
    
    ?>
    
        <?php
        if($row=mysqli_fetch_array($result))
            {
        ?>
        <form action="action-order.php" id="order" name="order" method="post">
<table>
         <tr>
                <td>کد کالا <span>*</span></td>
                <td> <input type="text" id="pro_code" name="pro_code" value="<?php echo($row ['pro_code']); ?>" readonly/></td>
         </tr>
         <tr>
                <td>نام کالا <span>*</span></td>
                <td> <input type="text" id="pro_name" name="pro_name" value="<?php echo($row ['pro_name']); ?>" readonly/></td>
         </tr>
        <tr>
            <td>تعداد کالای درخواستی<span>*</span></td>
            <td> <input type="text" id="pro_qty" name="pro_qty"  onchange="calc_price()"></td>
          </tr>
        <tr>
             <td>قیمت واحد کالا <span>*</span></td>
             <td> <input type="text" id="pro_price" name="pro_price" value="<?php echo($row['pro_price']); ?>" readonly/> تومان</td>
        </tr>
        <tr>
            <td>مبلغ قابل پرداخت</td>
            <td> <input type="text" id="total_price" name="total_price"   value="0"/> تومان</td>
        </tr>
        <tr>
            <td> <br> <br> <br></td>
            <td></td>
        </tr>
        <tr>
                <?php
                 $query2="SELECT*FROM users WHERE username='{$_SESSION['username']}'";
    $result2=mysqli_query($link,$query2);
    $user_row=mysqli_fetch_array($result2)
                ?>

                <td> نام و نام خانوادگی</td>
                <td><input type="text" id="realname" name="realname" value="<?php echo($user_row['realname'])?>" readonly/></td>
        </tr>
        <tr>
            <td>شماره تلفن</td>
            <td><input type="text" id="mobile" name="mobile" value="09" /></td>

        </tr>
       
        <tr>
            <td>پست الکترونیکی</td>
            <td><input type="text" id="email" name="email" value="<?php echo($user_row['email'])?>" readonly/></td>
        </tr>
        <tr>
            <td>ادرس کامل</td>
            <td>
                <textarea name="address" id="addess" cols="30" rows="3" wrap="virtual"></textarea>
            </td>
        </tr>
        <tr>
            <td><br> <br></td>
            <td> <input type="botton" value="خرید محصول" onclick="check_input();" class="btnbuy" readonly/></td>
        </tr>
         <?php
            }
    ?>
</table> 

    
    </form>
    <script type="text/javascript">
        function calc_price(){
            var pro_qty=<?php echo($row ['pro_qty']); ?>;
            var price=document.getElementById('pro_price').value;
            var count=document.getElementById('pro_qty').value;
            var total_pric;
            if(count>pro_qty){
                alert("تعداد موجودی انبار کمتر از درخواست شما است");
                document.getElementById('pro_qty').value=0;
                count=0;
            }
            if(count==0 || count=='')
                total_pric=0;
            else
                total_pric=count*price;

            document.getElementById('total_price').value=total_pric;
        }
        function check_input(){
            var r=confirm("از صحت اطلاعات وارد شده اطمیمنان دارید؟");
            if (r==true) {
                var validation=true;
                var count=document.getElementById('pro_qty').value;
                var mobile=document.getElementById('mobile').value;
                var addess=document.getElementById('addess').value;
                if (count==0||count=='') {
                    validation=false;
                }
                if (mobile.length<11) {
                    validation=false;
                }
                if (addess.length<15) {
                    validation=false;
                }
                if (validation) {
                    document.order.submit();
                }
                else
                    alert("برخی فیلدها به درستی پر نشده اند");
            }
        }
    </script>
</body>
</html>