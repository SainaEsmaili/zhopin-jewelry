<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<form name="register " method="post" action="action_register.php">
    <title>Document</title>
</head>
<body>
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
    <form action="action_form12.php" method="post" name="register">
   <table width="50%" border="0" style="margin-left:auto;margin-right:auto;">
    <tbody>
      <tr>
        <td>نام واقعی:</td>
        <td><input type="text" name="realname" id="realname"></td>
      </tr>
      <tr>
        <td>نام کاربری:</td>
        <td><input type="text" name="username" id="username"></td>
      </tr>
      <tr>
        <td>کلمه عبور:</td>
        <td><input type="text" name="password" id="password"></td>
      </tr>
      <tr>
        <td>تکرار کلمه عبور:</td>
        <td><input type="text" name="repassword" id="repassword"></td>
      </tr>
      <tr>
        <td>پست الکترونیکی:</td>
        <td><input type="text" name="email" id="email"></td>
      </tr>
      <tr>
        <td><input type="button" name="button " id="button" value="ثبت نام" onclick="check_empty();"></td>
        <td><input type="reset" name="reset" id="reset" value="بازنشانی"></td>
      </tr>
    </tbody>
  </table>
</form>  
</body>
</html>