<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="viewport" content="width=<form name="add-product" method="post" action="action-sign.php">

    <title>Document</title>
    <link rel="stylesheet" href="css/admin-products.css">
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
                    
                    <?php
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
    
    if(!(isset($_SESSION["state_login"]) &&$_SESSION["state_login"]===true && $_SESSION["user_type"]=="admin")){
       ?> 
        <script type="text/javascript">
               location.replace("index.php")
            </script>
      <?php 
    }
     $link=mysqli_connect("localhost","root","","zarva shop");
    if(mysqli_connect_errno())
        exit("خطایی با شرح زیر رخ داده است".mysqli_connect_error());
    
    $url=$pro_name=$pro_name=$pro_qty=$pro_price=$pro_image=$pro_detail= "";
    $btn_caption="افزودن کالا";
    $pro_code = "";
$pro_name = "";
$pro_qty = "";
$pro_price = "";
$pro_detail = "";
if(
    isset($_GET['action']) &&
    $_GET['action']=="edit" &&
    isset($_GET['id'])
)
{
    $id = $_GET['id'];

    $query = "SELECT * FROM p  WHERE pro_code='$id'";

    $result = mysqli_query($link , $query);

    $row = mysqli_fetch_array($result);

    $pro_code  = $row['pro_code'];
    $pro_name  = $row['pro_name'];
    $pro_qty   = $row['pro_qty'];
    $pro_price = $row['pro_price'];
    $pro_detail= $row['pro_detail'];
     $url="?id=$pro_code&action=edit";
        $btn_caption="ویرایش کالا";
}
         

   
 

    ?>
    <h1>صفحه ثبت محصول</h1>
    <form name="add-product" action="action-admin-products.php<?php if(!empty($url)) echo($url);?>" method="post" enctype="multipart/form-data">
        <table >
            <tr>
                <td>کد کالا <span>*</span></td>
                <td> <input type="text" id="pro_code" name="pro_code" value="<?php echo($pro_code); ?>" ></td>
            </tr>
            <tr>
                <td>نام کالا <span>*</span></td>
                <td> <input type="text" id="pro_name" name="pro_name" value="<?php echo($pro_name); ?>"></td>
            </tr>
            <tr>
                <td>موجودی کالا <span>*</span></td>
                <td> <input type="text" id="pro_qty" name="pro_qty" value="<?php echo($pro_qty); ?>"></td>
            </tr>
            <tr>
                <td>قیمت کالا <span>*</span></td>
                <td> <input type="text" id="pro_price" name="pro_price" value="<?php echo($pro_price); ?>"> </td>
            </tr>
            <tr>
                <td>اپلود تصویر کالا <span>*</span></td>
                <td> <input type="file" id="pro_image" name="pro_image" >
                    <?php
                    if(!empty($pro_image))
                        echo("<img src='imageshop/products/$pro_image' width='150px' height='100px' >");
                    ?>
                </td>
            </tr>
            <tr>
                <td>توضیحات تکمیلی کالا <span>*</span></td>
                <td> <input type="text" id="pro_detail" name="pro_detail" value="<?php echo($pro_detail); ?>"></td>
            </tr>
            <tr>
                <td><br><br></td>
                <td> <input type="submit" value="<?php echo($btn_caption); ?>"></td>
                
                <td> <input type="reset" value=" جدید"></td>
            </tr>

        </table>
    </form>
    <?php
     
    $query="SELECT *FROM p";
    $result=mysqli_query($link,$query);
    ?>
    <table>
        <tr>
            <td>کد کالا</td>
            <td> نام کالا</td>
            <td>موجودی کالا</td>
            <td>قیمت کالا</td>
            <td>تصویر کالا</td>
            <td>ابزار مدیریتی</td>
        </tr>
        <?php
        while($row=mysqli_fetch_array($result)){
        ?>
        <tr>
            <td> <?php echo($row['pro_code'])?></td>
            <td> <?php echo($row['pro_name'])?></td>
            <td> <?php echo($row['pro_qty'])?></td>
            <td> <?php echo($row['pro_price'])?></td>
            <td><img src="imageshop/products/<?php echo($row['pro_image'])?> " width="150px" height="100px" ></td>
            <td>
                <b><a href="action-admin-products.php?id=<?php echo($row['pro_code'])?>&action=delete">حذف</a></b>
                &nbsp;|&nbsp;
                 <b><a href="admin-products.php?id=<?php echo($row['pro_code'])?>&action=edit">ویرایش</a></b>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>