<?php
session_start();
?>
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
    if(isset($_POST['username'])&& !empty($_POST['username'])&&
        isset($_POST['password'])&& !empty($_POST['password'])){
          $username=$_POST['username'];
            $password=$_POST['password'];
            }
    else
        exit("برخی فیلد ها مقدار دهی نشده اند");
    $link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());
    $query="SELECT*FROM users WHERE username='$username' AND password='$password'";
    $result=mysqli_query($link,$query);
    $row=mysqli_fetch_array($result);

    if($row){
        ?>
        
        <a class="b" href="index.php">دیدن فروشگاه</a>
       
        <?php
        echo"{$row['realname']} به فروشگاه خوش امدید ";
         $_SESSION['state_login'] = true;
         $_SESSION['username'] = $username;
        if($row["type"]==0){
            $_SESSION['user_type'] = "public";
        }
        elseif($row["type"]==1){
            $_SESSION['user_type'] = "admin";
            ?>
            <script type="text/javascript">
               location.replace("admin-products.php")
            </script>
            <?php
        }
        
    exit();
    }
    else
        exit("نام کاربری یا رمز عبور یافت نشد");
   
    mysqli_close($link);
 ?>
 


    </div>
</body>
</html>