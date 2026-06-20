<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=<form name="register" method="post" action="action-sign.php">
    <title>Document</title>
    <link rel="stylesheet" href="css/signup.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
    <main>
      <div class="main">
              <div class="main">
             <div class="right container">
              <div class=" p-slider">
                <a href="index.html"> 《 </a>
            </div>
              
         <form action="action-sign.php" method="post" name="register"> 

            <div class="inputs">
                <h3><a href="login.php">ورود/</a>ثبت نام</h3>
                <input type="text" name="realname" id="realname" placeholder="نام واقعی">
                <input type="text" name="username" id="username" placeholder="نام کاربری ">
                <input type="text"  name="email" id="email" placeholder="ایمیل ">
                <input type="text" name="password" id="password" placeholder="رمز ورود">
                <input type="text"  name="repassword" id="repassword" placeholder=" تکرار رمز ورود">
               <input class="btnsign" type="button" name="button " id="button" value="ایجاد حساب" onclick="check_empty();">
                <input  class="btnsign" type="reset" name="reset" id="reset" value="بازنشانی">
                
            </div>
            </form>
            <div class="sign-up">
                <p>حساب دارید؟   <a href="login.php" >وارد حساب شوید </a></p>
            </div>
        </div>
        <div class="left">
            <img src="image/p8.jpg" alt="">
            <img src="image/p7.jpg" alt=""><img src="image/p17.jpg" alt="">
        </div>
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