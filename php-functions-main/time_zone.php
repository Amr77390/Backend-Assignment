<?php

echo "المنطقة الزمنية الافتراضية: " . date_default_timezone_get() . "<br>";

date_default_timezone_set("Europe/London");
echo "الوقت في لندن: " . date("Y-m-d H:i:s") . "<br>";

date_default_timezone_set("America/New_York");
echo "الوقت في نيويورك: " . date("Y-m-d H:i:s");
?>
