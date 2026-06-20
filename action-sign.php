<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/actions.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
    <div class="main"> 
<?php
    if(isset($_POST['realname']) && !empty($_POST['realname']) &&
    isset($_POST['username']) && !empty($_POST['username']) &&
    isset($_POST['password']) && !empty($_POST['password']) &&
    isset($_POST['repassword']) && !empty($_POST['repassword']) &&
    isset($_POST['email']) && !empty($_POST['email']) 
    ){
$realname=$_POST['realname'];
$username=$_POST['username'];
$password=$_POST['password'];
$repassword=$_POST['repassword'];
$email=$_POST['email'];
}
else{
    exit("برخی از فیلد ها مقدار دهی نشده");
    
}
  if($password!==$repassword)
        exit("رمز ها با یکدیگر مطابقت ندارد");
    if(filter_var($email,FILTER_VALIDATE_EMAIL)===false)
        exit("ایمیل وارد شده صحیح نیست");
    $link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());
    $query="INSERT INTO users (realname,username,password,email,type) VALUES('$realname','$username','$password','$email','0')";
    if(mysqli_query($link,$query)===true){
        echo$realname." گرامی عضویت شما با نام کاربری ".$username."در فروشگاه با موفقیت ثبت شد";
      
    }
        else
        echo"عضویت شما در فروشگاه ثبت نشد";
    mysqli_close($link);
    ?>

    <a class="b" href="index.php">دیدنg فروشگاه</a>
    </div>
</body>
</html>