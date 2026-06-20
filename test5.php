<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="test12.php" method="post">

<button type="button" onclick="minus()">

-

</button>

<input
type="text"
name="order_count"
id="order_count"
value="1"
readonly
>

<button type="button" onclick="plus()">

+

</button>

<br><br>

<input type="submit" value="ثبت سفارش">

</form>
<script>

function plus()
{
    var count =
    document.getElementById("order_count");

    count.value =
    parseInt(count.value) + 1;
}

function minus()
{
    var count =
    document.getElementById("order_count");

    if(parseInt(count.value) > 1)
    {
        count.value =
        parseInt(count.value) - 1;
    }
}

</script>
</body>
</html>