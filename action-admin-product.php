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
   <?php
        $pro_code=$_POST['pro_code'];
        $pro_name=$_POST['pro_name'];
        $pro_qty=$_POST['pro_qty'];
        $pro_price=$_POST['pro_price'];
        $pro_image=basename($_FILES["pro_image"]["name"]);
        $pro_detail=$_POST['pro_detail'];
    $link=mysqli_connect("localhost","root","","zarva shop");
           $query="INSERT INTO p 
           (pro_code,
           pro_name,
           pro_qty,
           pro_price,
           pro_image,
           pro_detail)
        VALUES('$pro_code','$pro_name','$pro_qty','$pro_price','$pro_image','$pro_detail')";
   ?>
</body>
</html>