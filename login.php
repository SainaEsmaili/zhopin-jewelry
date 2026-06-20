<?php
session_start();


// اگر کاربر قبلاً وارد شده
if (isset($_SESSION['username'])) {
    header("Location: message.php?type=already");
    exit();
    

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
<meta name="viewport" content="width=<form name="register" method="post" action="action-login.php">
    <title>Document</title>
     <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
    <main>
        <div class="main">
             <div class="right container">
              <div class=" p-slider">
                <a href="index.php"> بازگشت </a>
            </div>
        <form action="action-login.php" method="post" name="register"> 

            <div class="inputs">
                <h3>ورود<a href="signup.php">/ثبت نام</a>   </h3>
                <input type="text" name="username" id="username" placeholder="نام کاربری ">
             
                <input type="text" name="password" id="password" placeholder="رمز ورود">
                  <input class="btnsign" type="button" name="button " id="button" value="ورود حساب" onclick="check_empty();">
                <input  class="btnsign" type="reset" name="reset" id="reset" value="بازنشانی">
                <a href="#" class="p">رمز عبور را فراموش کرده اید؟</a>

            </div>
        </form>
            <div class="sign-up">
                <p>هنوز حسابی ندارید؟   <a href="signup.php">ثبت نام </a></p>
            </div>
        </div>
        <div class="left">
            <img src="image/p8.jpg" alt="">
            <img src="image/p7.jpg" alt=""><img src="image/p17.jpg" alt="">
        </div>
        </div>
    </main>

    <script type="text/javascript">
    function check_empty()
    {
      var username='';
      username=document.getElementById("username").value;
      if(username=='')
        alert("وارد کردن نام کاربری الزامی است");
      else{
        var r=confirm("از صحت اطلاعات وارد شده اطمینان دارید؟");
        if(r==true)
          document.register.submit();
      }
    }
  </script>
</body>
</html>