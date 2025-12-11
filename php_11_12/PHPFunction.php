<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php function ฟังก์ชันที่มีพร้อมใช่งานใน php </title>
</head>
<body>
    <h1>PHP Built-in function ฟังก์ชันที่มีพร้อมใช่งานใน php </h1>
    <h2>ทดสอบการใช้ function datte</h2>
    <?php
       echo "วันนี้วันที่".date("d/m/y") . "<br>";
       echo "เวลาปัจจุบัน" . date("H/i:sa") . "<br>";
       echo "วันนี้เป็นวัน" . date ("l");
    ?>
    <h2>ทดสอบการใช้ function date_diff</h2>
    <?php
       $date1 = date_create("2005-12-30");
       $date2 = date_create($datetim='now'); // วันที่ปัจจุบัน
       $diff = date_diff($date1,$date2);
       echo "จำนวนวันระหว่างวันที่ 30 ธันวาคม 2005 ถึง 11 ธันวาคม 2025 คือ"
       . $diff->days . "วัน<br>";
       echo "หรือเท่ากัน" . $diff->y . "ปี,"
                     . $diff->m . "เดือน,"
                     . $diff->d . "วัน,";
    ?>
    
    
    <h2>ทดสอบการใช้ Math function</h2>
    <?php
    $num1 = 10.3;
    $num2 = 15.7;
    $pi = 3.14159;
    echo "ค่าปัดขึ้นของ $num1 คือ " . ceil($num1) . "<br>";
    echo "ค่าปัดลงของ $num2 คือ " . floor($num2) . "<br>";
    echo "ค่าของ pi ปัดเป็นทศนิม 2 ตำแหน่ง คือ " . round($pi, 2) . "<br>";
    echo "ค่าของ pi คือ " . pi() . "<br>";
    echo "ค่าของยกกำลัง 3 ของ 5 คือ " . pow(5, 3) . "<br>";
    echo "ค่ารากที่สองของ 49 คือ " . sqrt(49) . "<br>";
    echo "ค่าสุ่มระหว่าง 1 ถึง 100 คือ " . rand(1, 100) . "<br>";
    echo "ค่าสุ่มระหว่าง 50 ถึง 150 คือ " . rand(50 , 150) . "<br>";
    echo "ค่าสุ่ม คือ " . rand() . "<br>";
    $arr = array(3, 5, 1, 8, 2);
    echo "ค่าสูงสุดใน Array คือ " . max($arr) . "<br>";
    echo "ค่าต่ำสุดใน Array คือ " . min($arr) . "<br>";
    ?>


    <h2>ทดสอบการใช้ String function</h2>
    <?php
    $str = "Hello php function";
    echo "ความยาวของสติง '$str'เมื่อแปลงเป็นตัวพิมพ์ใหญ่ทั้งหมด คือ " . "ตัวอักษร<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ทั้งหมด คือ" . strtoupper($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์เล็กทั้งหมด คือ" . strtoupper($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ตัวแรก คือ" . ucfirst($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ทุกคำ คือ" . ucwords($str) . "<br>";
    $substr = "php";
    echo "ต่ำแหน่งของคำว่า '$substr'ในสติง'$str คือ" . strpos($str, $substr) . "<br>";
    $replace = str_replace("function","ฟังก์ชัน", $str);
    echo "เมื่อแทนที่คำว่า 'function'ด้วย'ฟังก์ชัน' จะได้สติงใหม่คือ '$replace'<br>" ;
    $str2 = "  php  function   with  Spaces   ";
    echo "สตริงก่อนลบช่องว่างด้านหน้าและด้านหลัง: '" . $str2 . "<br>";
    echo "สตริงก่อนลบช่องว่างด้านหน้าและด้านหลัง: '" . trim($str2) . "<br>";
    ?>
    <?php myFooter();     ?>


</body>
</html>
<?php
    function myFooter() {
        echo "<footer><hr>";
        echo "<p>php Built-in Function Example &copy; 2024</p>";
        echo "<p>สร้างโดย: jitsupa </p>";
        echo "</footer>";
    }


?>