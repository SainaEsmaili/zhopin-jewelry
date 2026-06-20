<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/p.css">
    <link rel="stylesheet" href="css/normalize.css">
</head>
<body>
   
    <main>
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
<a href="contact.php">ارتباط با ما</a>                    <?php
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
            <div class=" p-slider">
                <a href="index.php"> بازگشت </a>
            </div>

             <div class="top-third">
                        <h2> محصولات ما</h2>
                        <p> جواهرات منتخب از کالکشن لوکس ژوپین</p>
                    </div>
<table class="table">
    <tr>
        <?php
        // اطلاعات اتصال
         
        $host = "localhost";
        $user = "root";
        $pass = "";
        $dbname = "zarva shop";  // اسم پایگاه داده شما

        // اتصال به پایگاه داده
        $conn = new mysqli($host, $user, $pass, $dbname);

        // بررسی خطا
        if ($conn->connect_error) {
            die("خطا در اتصال: " . $conn->connect_error);
        }

        // کوئری سلکت
        
        $sql = "SELECT*FROM p";
        $result = $conn->query($sql);

        $counter = 0; // شمارنده برای کنترل ستون‌ها

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
               <td class="product">
                <a href="choise.php?id=<?php echo $row["pro_code"];?>">
                    <img src="imageshop/products/<?php echo $row["pro_image"];?>" alt="">
                    <br>
                    <h4> <?php
                    echo $row["pro_name"];
                    ?></h4>
                     
                    <p>قیمت :<?php echo $row["pro_price"];?>&nbsp;تومان</p>
                     
                     
                    <p>ویژگی :<?php echo substr($row["pro_detail"],0,120);?></p>
                    
                </a>

            </td>
                <?php
                $counter++;

                // هر سه تا داده یک سطر جدید
                if ($counter % 3 == 0) {
                    echo "</tr><tr>";
                }
            }
        } else {
            echo "<td colspan='3'>داده‌ای یافت نشد</td>";
        }

        echo "</tr>";
        $conn->close();
        ?>
    </tr>
</table>
<div class="buttondiv">

         <a href="products.php"  class="bottom-third">
                        <button>مشاهده صفحه بعدی کالکشن</button>
                    </a>
        </div>
                    
               
            
           <footer id="footer">
            <div class="container footer-part">
                    <div class="start-footer">
                        
                        <div class="right">
                        <img src="image/nemad.svg" alt="">

                            <div class="right2"> 
                                <img src="image/logo remove.png" alt="">
                        <p>زیبایی ناب، ساخته با ظرافت و عشق.</p>
                            </div>
                         </div>
                         <div class="left">
                           <a href="index.html">خانه</a>
                    <a href="products.php">محصولات</a>
                    <a href="#footer">درباره ما</a>
                    <a href="#footer">ارتباط با ما</a>
                         </div>
                    </div>


                <div class="bottom-footer">
                    <div>
                        <h4>تلفن:</h4>
                        <p>021 55443322</p>
                        <p>0912***2222</p>
                    </div>
                    <div>
                        <h4>ایمیل:</h4>
                        <p>gopin@gmail.com</p>
                        <p>supportgopin@gmail.com</p>
                    </div>
                    <div>
                        <h4>ساعات کاری:</h4>
                        <p>شنبه-چهارشنبه:9:00-6:00</p>
                        <p>پنچ شنبه:10:00-4:00</p>
                        <p>جمعه:تعطیل</p>
                    </div>
                    <div>
                        <h4>ادرس:</h4>
                        <p>تهران-فرشته-بلوار فرهنگ-پلاک123-عمارت ژوپین</p>
                    </div>
                </div>
            </div>
        </footer>  
    </main>
</body>
</html>