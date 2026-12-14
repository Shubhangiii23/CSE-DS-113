<?php

// If-else
$a = 10;

if($a > 5)
    echo "Greater<br>";
else
    echo "Smaller<br>";

// Loop
for($i = 1; $i <= 5; $i++)
{
    echo $i . "<br>";
}

// Array
$arr = array(10, 20, 30);

foreach($arr as $x)
{
    echo $x . "<br>";
}

// Function
function add($a, $b)
{
    return $a + $b;
}

echo "Sum = " . add(5, 3);

?>