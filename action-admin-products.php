<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Document</title>
     <link rel="stylesheet" href="css/actionadmin.css">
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

    <div class="main">
<?php

session_start();

$link = mysqli_connect("localhost", "root", "", "zarva shop");

if (!$link) {
    die("خطا در اتصال به دیتابیس");
}

$target_dir = "imageshop/product/";

$action = $_GET["action"] ?? "";

/*=========================================
DELETE
=========================================*/
if ($action == "delete") {

    $id = intval($_GET["id"] ?? 0);

    if ($id > 0) {

        // گرفتن عکس
        $res = mysqli_query(
            $link,
            "SELECT pro_image FROM products WHERE pro_code=$id"
        );

        $row = mysqli_fetch_assoc($res);

        // حذف عکس از پوشه
        if ($row && !empty($row["pro_image"])) {

            $img_path = $target_dir . $row["pro_image"];

            if (file_exists($img_path)) {
                unlink($img_path);
            }
        }

        // حذف محصول
        mysqli_query(
            $link,
            "DELETE FROM p WHERE pro_code=$id"
        );

        echo "محصول حذف شد";

    } else {

        echo "آیدی نامعتبر است";
    }

    exit;
}

/*=========================================
EDIT
=========================================*/
if ($action == "edit") {

    $id = intval($_GET["id"] ?? 0);

    if ($id <= 0) {
        die("آیدی نامعتبر است");
    }

    $pro_name   = trim($_POST["pro_name"] ?? "");
    $pro_qty    = trim($_POST["pro_qty"] ?? "");
    $pro_price  = trim($_POST["pro_price"] ?? "");
    $pro_detail = trim($_POST["pro_detail"] ?? "");

    // جلوگیری از فیلد خالی
    if (
        empty($pro_name) ||
        empty($pro_qty) ||
        empty($pro_price) ||
        empty($pro_detail)
    ) {
        die("لطفا همه فیلدها را کامل کنید");
    }

    // گرفتن اطلاعات قبلی
    $result = mysqli_query(
        $link,
        "SELECT * FROM products WHERE pro_code=$id"
    );

    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        die("محصول پیدا نشد");
    }

    $pro_image = $product["pro_image"];

    // اگر عکس جدید انتخاب شد
    if (
        isset($_FILES["pro_image"]) &&
        $_FILES["pro_image"]["name"] != ""
    ) {

        $tmp_name = $_FILES["pro_image"]["tmp_name"];

        // حذف عکس قبلی
        $old_img = $target_dir . $product["pro_image"];

        if (file_exists($old_img)) {
            unlink($old_img);
        }

        // آپلود عکس جدید
        $pro_image =
            time() . "_" .
            basename($_FILES["pro_image"]["name"]);

        $target_file = $target_dir . $pro_image;

        if (getimagesize($tmp_name)) {

            move_uploaded_file(
                $tmp_name,
                $target_file
            );
        }
    }

    // آپدیت
    $query = "UPDATE products SET
        pro_name='$pro_name',
        pro_qty='$pro_qty',
        pro_price='$pro_price',
        pro_image='$pro_image',
        pro_detail='$pro_detail'
        WHERE pro_code=$id";

    if (mysqli_query($link, $query)) {

        echo "ویرایش انجام شد";

    } else {

        echo "خطا در ویرایش";
    }

    exit;
}

/*=========================================
ADD
=========================================*/

$pro_name   = trim($_POST["pro_name"] ?? "");
$pro_qty    = trim($_POST["pro_qty"] ?? "");
$pro_price  = trim($_POST["pro_price"] ?? "");
$pro_detail = trim($_POST["pro_detail"] ?? "");

$pro_image = "";

// جلوگیری از ثبت فیلد خالی
if (
    empty($pro_name) ||
    empty($pro_qty) ||
    empty($pro_price) ||
    empty($pro_detail)
) {
    die("لطفا همه فیلدها را کامل کنید");
}

// آپلود عکس
if (
    isset($_FILES["pro_image"]) &&
    $_FILES["pro_image"]["name"] != ""
) {

    $tmp_name = $_FILES["pro_image"]["tmp_name"];

    $pro_image =
        time() . "_" .
        basename($_FILES["pro_image"]["name"]);

    $target_file = $target_dir . $pro_image;

    if (getimagesize($tmp_name)) {

        move_uploaded_file(
            $tmp_name,
            $target_file
        );
    }
}

// ثبت محصول
$query = "INSERT INTO p
(pro_name, pro_qty, pro_price, pro_image, pro_detail)
VALUES
('$pro_name','$pro_qty','$pro_price','$pro_image','$pro_detail')";

if (mysqli_query($link, $query)) {

    echo "محصول اضافه شد";

} else {

    echo "خطا در ثبت محصول";
}

?>
<a class="b" href="admin-products.php">بازگشت به محصولات</a>
</div>
</body>
</html>