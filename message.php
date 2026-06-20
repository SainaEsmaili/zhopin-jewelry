<?php
session_start();

$message = "";

if (isset($_GET['type'])) {
    if ($_GET['type'] == "already") {
        $message = "شما قبلاً وارد شده‌اید و نیازی به ثبت‌نام ندارید.";
    }

    elseif ($_GET['type'] == "logout") {
        $message = "شما با موفقیت از حساب کاربری خود خارج شدید.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>پیام</title>
     <link rel="stylesheet" href="css/message.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>

<body>
<div class="main">
<h2><?php echo $message; ?></h2>

<a href="index.php" class="aa">بازگشت به صفحه اصلی</a>
<a href="logout.php" class="aa">خروج از حساب</a>
</div>


</body>
</html>