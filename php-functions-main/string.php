<?php
echo "<h2>String Functions Practice</h2>";

$text = "Hello PHP World";

echo "النص: $text<br>";
echo "عدد الأحرف: " . strlen($text) . "<br><br>";

echo "Uppercase: " . strtoupper($text) . "<br>";
echo "Lowercase: " . strtolower($text) . "<br><br>";

echo "ucfirst: " . ucfirst("php is fun") . "<br>";
echo "ucwords: " . ucwords("php is fun") . "<br><br>";

echo "استبدال PHP بـ Programming: " . str_replace("PHP", "Programming", $text) . "<br><br>";

echo "أول 5 أحرف: " . substr($text, 0, 5) . "<br><br>";

echo "موقع كلمة PHP: " . strpos($text, "PHP") . "<br><br>";

echo "النص معكوس: " . strrev($text) . "<br><br>";

echo "Trim: '" . trim("   Hello   ") . "'<br><br>";

$arr = explode(" ", $text);
echo "Explode:<br>";
print_r($arr);
echo "<br><br>";

echo "Implode: " . implode("-", $arr) . "<br><br>";

echo "تكرار النص: " . str_repeat("*", 10) . "<br>";

?>
