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
<a href="contact.php">ارتباط با ما</a>                    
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
    <p>برای ارسال پیام ابتدا باید وارد سایت شوید</p>
    <br>
    <p>در صورتی که عضو هستید برای ورود <a class="aa" href="login.php">اینجا </a>کلیک کنید</p>
    <p>در صورتی که عضو نیستبد برای ثبت نام  <a class="aa" href="signup.php">اینجا</a>کلیک کنید</p>
    <br>
    <?php
    exit();
    }
    $query="SELECT*FROM users ";
    $result=mysqli_query($link,$query);
    
    ?>
    
        <?php
        if($row=mysqli_fetch_array($result))
            {
        ?>
        <form action="action-contact.php" id="contact" name="contact" method="post">
<table>
        
                <?php
                 $query2="SELECT*FROM users WHERE username='{$_SESSION['username']}'";
    $result2=mysqli_query($link,$query2);
    $user_row=mysqli_fetch_array($result2)
                ?>

                <td> نام و نام خانوادگی</td>
                <td><input type="text" id="realname" name="realname" value="<?php echo($user_row['realname'])?>" readonly/></td>
        </tr>
       
       
        <tr>
            <td>پست الکترونیکی</td>
            <td><input type="text" id="email" name="email" value="<?php echo($user_row['email'])?>" <input
</td>
        </tr>
        <tr>
            <td>پیام</td>
            <td>
                <textarea name="message" id="message" cols="30" rows="3" wrap="virtual"></textarea>
            </td>
        </tr>
        <tr>
            <td><br> <br></td>
            <td> <input  class="submit" type="reset" value="جدید" readonly/>

<input  class="submit" value="ارسال"  onclick="confirmSend()" readonly/></td>
        </tr>
         <?php
            }
    ?>
</table> 

    <input type="hidden" name="username" value="<?php echo $_SESSION['username']; ?>">
    </form>
     <script>
function confirmSend(){

  let msg = document.getElementById("message").value;
      if(msg.length < 30)
        alert("پیام باید حداقل 30 نویسه باشد");
      else{
        var r=confirm("آیا مطمئن هستی پیام ارسال شود؟");
        if(r==true)
          document.contact.submit();
      }
}
</script>
</body>
</html>