<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
       if(isset($_POST['order_count'])&& !empty($_POST['order_count']))
{
    $order_count = $_POST['order_count'];
    echo $order_count;
}
else
{
    $order_count = 1;
    echo $order_count;
}
?>
</body>
</html>