<?php
// a) Arithmetic Operators
echo "<h3>Arithmetic Operators</h3>";
$num1 = 10;
$num2 = 5;

echo "Variable 1= ".($num1). " and Variable 2= ".($num2)."<br><br>";

echo "Sum: " . ($num1 + $num2) . "<br>";
echo "Difference: " . ($num1 - $num2) . "<br>";
echo "Product: " . ($num1 * $num2) . "<br>";
echo "Division: " . ($num1 / $num2) . "<br>";
echo "Modulus: " . ($num1 % $num2) . "<br>";


// b) Assignment Operators
echo "<h3>Assignment Operators</h3>";
$x = 10;
echo "Initial value: " . $x . "<br>";

$x += 5;
echo "After += 5: " . $x . "<br>";

$x -= 3;
echo "After -= 3: " . $x . "<br>";

$x *= 2;
echo "After *= 2: " . $x . "<br>";

$x /= 4;
echo "After /= 4: " . $x . "<br>";

$x %= 3;
echo "After %= 3: " . $x . "<br>";


// c) Logical Operators
echo "<h3>Logical Operators</h3>";
$number = 78;

if ($number > 1 && $number < 100 && $number % 2 == 0) {
    echo $number . " is between 1 and 100 and is an even number.";
} else {
    echo $number . " does not meet the conditions.";
}


?>