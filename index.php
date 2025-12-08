<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>1.เขียนเว็บ php ที่แสดงผลชื่อจริง นามสกุล</h1>
    <?php
    $name = "ปัฐถากรณ์ อู่อรุณ";
    $dev = "เทคโนโลยีสารสนเทศ";
    $class = "ปวช.2";
    $age = "อายุ 17";
    echo "<h3>$name</h3>";
    echo "<h3>$dev</h3>";
    echo "<h3>$class</h3>";
    echo "<h3>$age</h3>";
    ?>
    <h1>2.เว็บคำนวณส่วนลดของราคา 1500 บาท ลด 15% จะเป็นราคากี่บาท </h1>
    <?php
    $price = "1500";
    $percent = "15";
    $result = $price * ($percent / 100);
    echo "<h3>ราคาสินค้า " . $price . " บาท</h3>";
    echo "<h3>ส่วนลด " . $result . " บาท</h3>";
    echo "<h3>ราคาสุทธิ " . $price - $result . " บาท</h3>";
    ?>
</body>

</html>