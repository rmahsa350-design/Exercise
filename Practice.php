<?php

$organization = array(
    "فنی و مهندسی" => array("علی رضایی", "محمد کریمی", "حسین محمودی", "رضا اکبری"),
    "منابع انسانی" => array("سارا احمدی", "مریم حسینی"),
    "مالی" => array("امیر نوری", "زهرا صادقی", "نگار رحیمی")
);

foreach ($organization as $deptName => $staff) {
    
    echo "<b>گروه شغلی: " . $deptName . "</b><br>";
    
    foreach ($staff as $person) {
        echo "- کارمند: " . $person . "<br>";
    }
    
    echo "<hr>";
}

?>
