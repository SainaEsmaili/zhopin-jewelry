<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <main id="main">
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
                    <a href="contact.php">ارتباط با ما</a>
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
            <section class="first">
                <div class="container section-first">
                      
                  <div class="first-start">
                    <img src="image/j1.jpg" alt="">
                  </div>
                  <div class="first-end">
                        <h2><span>ژوپین</span> | جواهری فراتر از درخشش</h2>
                        <p>زیبایی ناب، ساخته با ظرافت و عشق.</p>
                     </div>
                </div>
            </section>
            <section class="second">
                <div class="container section-second">
                    <div class="item">
                          <h4>500+</h4>
                       <div>
                        <p>مشتری راضی</p>
                        <p>افتخار ما ، لبخند و اعتماد شما است.</p>
                       </div>
                    </div>
                    <div class="item">
                           <h4>150+</h4>
                       <div>
                        <p>جواهر کاستومایز شده</p>
                        <p>ساخته‌شده دقیقاً بر اساس سلیقه‌ی شما. </p>
                       </div>
                    </div>
                   <div class="item">
                    <h4>10+</h4>
                       <div>
                        
                        <p>سال سابقه درخشان</p>
                        <p>تجربه ، هنر و اصالت در هر قطعه.</p>
                       </div>
                        
                    </div>
                </div>
            </section>
            <div class="top-third">
                        <h2> محصولات ما</h2>
                        <p> جواهرات منتخب از کالکشن لوکس ژوپین</p>
                    </div>
            <table class="ttable">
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
                if($counter<3){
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
        }
        
            }

        echo "</tr>";
        $conn->close();
        ?>
    </tr>
</table>
<div class="buttondiv">

         <a href="products.php"  class="bottom-third">
                        <button>مشاهده کالکشن</button>
                    </a>
        </div>
            <!-- <section class="third">
                <div class="container section-third">
                    <div class="top-third">
                        <h2> محصولات ما</h2>
                        <p> جواهرات منتخب از کالکشن لوکس ژوپین</p>
                    </div>
                    <div class="center-third">
                         <div class="bottom">
                         <div class="bottom-third ">
                        <button>مشاهده کالکشن</button>
                    </div>   کالکشن مشاهده
                    </div>
                        <a href="#" class="product 1">
                            <img src="image/p1.jpg" alt="">
                            <div class="product-text">
                               <h4> یاقوت کبود</h4>
                                <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار با نگین یاقوت</p>
                                </div>
                            </div>
                        </a>
                         <a href="choise.html"  class="product p3">
                            <img src="image/p2.jpg" alt="">
                            <div class="product-text">
                                <h4> یاقوت کبود</h4>
                                  <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار با نگین یاقوت</p>
                                </div>
                            </div>
                        </a>
                        <a href="#"  class="p3 product  ">
                            <img src="image/p3.jpg" alt="">
                            <div class="product-text">
                               <h4> افتاب</h4>
                                 <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار باتراش برلیان</p>
                                </div>
                            </div>
                            </a>
                            
                        </div>
                       <a href="products.html" class="bottom-third p3">
                        <button>مشاهده کالکشن</button>
                    </a>
                    </div>
                     
                
            </section> -->
            <!-- <section class="forth">
                <div class="container section-forth">
                     <div class="top-third">
                        <p> جواهرات کاستومایز از کالکشن لوکس ژوپین</p>
                    </div>
                    <div class="center-third">
                         <div class="bottom">
                         <div class="bottom-third">
                        <button>مشاهده کاستومایزها</button>
                    </div>                  
                        </div>
                        <a href="#"  class="product">
                            <img src="image/p4.jpg" alt="">
                            <div class="product-text">
                               <h4>  ستاره شب</h4>
                               <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار با نگین یاقوت</p>
                                </div>
                            </div>
                        </a>
                         <a href="#"  class="product p3">
                            <img src="image/p5.jpg" alt="">
                            <div class="product-text">
                                <h4>   ستاره شب</h4>
                                  <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار با نگین یاقوت</p>
                                </div>
                            </div>
                        </a>
                        <a href="#"  class="product p3">
                            <img src="image/p6.jpg " alt="">
                            <div class="product-text">
                               <h4>  طلای ماه</h4>
                              <div class="overflow">
                                     <p>قیمت: ۵,۵۰۰,۰۰۰,۰۰۰ تومان</p>
                                <p>ویژگی: طلای ۲۴ عیار باتراش برلیان</p>
                                </div>
                            </div>
                        </a>
                       
                    </div>
                    <a href="products.html"  class="bottom-third p3">
                        <button>مشاهده کاستومایزها</button>
                    </a>
                </div>
            </section> -->
            <div class="top-third">
                        <p> جواهرات کاستومایز از کالکشن لوکس ژوپین</p>
                    </div>
             <table class="ttable">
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

        $counter = 3; // شمارنده برای کنترل ستون‌ها

        
             
         
        if ($result->num_rows > 0) {
             
            while ($row = $result->fetch_assoc()) {
                if($counter<6){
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
        }
        
            }

        echo "</tr>";
        $conn->close();
        ?>
    </tr>
</table>
<div class="buttondiv">

         <a href="products.php"  class="bottom-third">
                        <button>مشاهده کاستومایزها</button>
                    </a>
        </div>
            <section class="fifth">
                <div class="container section-fifth">
                    <div class="start-fifth">
                        <h4>عضویت در باشگاه ژوپین و دسترسی به پیشنهادهای ویژه</h4>
                        <a href="#">عضویت</a>

                    </div>
                     <div class="end-fifth1">
                        <div class="end-fifth">
                        <img src="image/p7.jpg" alt="">
                    </div>
                     </div>
                </div>
            </section>
             
           <?php
$conn = mysqli_connect("localhost", "root", "", "zarva shop");

if(!$conn){
    die("Connection failed");
}
?>

<section class="customer-reviews   container">

    <div class="reviews-header">
        <h2>نظرات خاص مشتریان جواهرات روپین</h2>

        
    </div>

    <div class="reviews-container" id="reviewsContainer">

        <?php

        $query = "SELECT * FROM opinion ";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)){

        ?>

            <div class="review-card">

                <h3>
                    <?php echo htmlspecialchars($row['username']) ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($row['message']) ?>
                </p>

                <small>
                    <?php echo htmlspecialchars($row['email']) ?>
                </small>
            </div>

        <?php } ?>

    </div>
 <div class="review-buttons">
            <button id="prevReview">❮</button>
            <button id="nextReview">❯</button>
        </div>
</section>


            <section class="sixth">
                <div class="container section-sixth">
                    
                    <div class="sixth-end">
                         <div class="end-sixth">
                        <img src="image/p8.jpg" alt="">
                    </div>
                    </div >
                    <div class="start-sixth">
                     <h4>هر درخشش، داستانی دارد…
                        داستان تو را با جواهری که خودت طراحی می‌کنی آغاز کن.</h4>                           
                     <a href="#">خلق جواهر من</a>

                    </div>
                </div>
            </section>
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
                            <a href="#">خانه</a>
                            <p>محصولات</p>
                            <p >درباره ما</p>
                            <p>ارتباط با ما</p>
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
                        <p>تهران-فرشته-بلوار فرهنگ</p>
                        <p>-پلاک123-عمارت ژوپین</p>
                    </div>
                </div>
             </div>
            </footer>
    </main>
    <script>
 const reviewsContainer = document.getElementById("reviewsContainer");

document.getElementById("prevReview").onclick = () => {
    reviewsContainer.scrollBy({
        left: 350,
        behavior: "smooth"
    });
}; 

document.getElementById("nextReview").onclick = () => {
    reviewsContainer.scrollBy({
        left: -350,
        behavior: "smooth"
    });
};
</script>
</body>
</html>