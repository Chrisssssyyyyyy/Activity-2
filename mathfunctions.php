<!DOCTYPE html>
<html>
<body>
    <?php
    function addNumbers($num1, $num2) {
        return $num1 + $num2;
    }

    $a = 10;
    $b = 5;
    $sum = addNumbers($a, $b);

    echo "<p>The sum of $a and $b is: <strong>$sum</strong></p>";
  ?>
</body>
</html>