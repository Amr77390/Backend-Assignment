<?php
echo "<h2>Array Functions Practice</h2>";

$numbers = [10, 20, 30];
echo "المصفوفة الأصلية:<br>";
print_r($numbers);
echo "<br><br>";

echo "عدد العناصر: " . count($numbers) . "<br><br>";

array_push($numbers, 40);
echo "بعد الإضافة:<br>";
print_r($numbers);
echo "<br><br>";

array_pop($numbers);
echo "بعد حذف آخر عنصر:<br>";
print_r($numbers);
echo "<br><br>";

array_unshift($numbers, 5);
echo "بعد إضافة عنصر في البداية:<br>";
print_r($numbers);
echo "<br><br>";

array_shift($numbers);
echo "بعد حذف أول عنصر:<br>";
print_r($numbers);
echo "<br><br>";

echo "المصفوفة معكوسة:<br>";
print_r(array_reverse($numbers));
echo "<br><br>";

if (in_array(20, $numbers)) {
    echo "20 موجودة في المصفوفة<br>";
}

$names = ["Ali", "Sara"];
$merged = array_merge($numbers, $names);
echo "بعد دمج الأسماء مع الأرقام:<br>";
print_r($merged);
echo "<br><br>";

$dup = [1,1,2,2,3];
echo "بعد حذف القيم المكررة:<br>";
print_r(array_unique($dup));
echo "<br>";
?>
