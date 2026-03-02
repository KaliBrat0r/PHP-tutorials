<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/main.css">
    <title>Document</title>
</head>
<body>
    <?php
    // Arithmetic Operators
    echo 33 + 36;
    echo "<br>";
    echo 70 -1;
    echo "<br>";
    echo 5 * 7;
    echo "<br>";
    echo 100 / 4;
    echo "<br>";
    echo 10 % 3;
    echo "<br>";
    echo 2 ** 3;
    echo "<br>";
    echo 10 + 5 * 2;
    echo "<br>";
    echo (10 + 5) * 2;
    echo "<br>";
    ?>
    <p style='text-decoration: underline;'> $a:</p>
    <!-- Assignment Operators -->
    <?php
    $a = 10;
    $a += 5; // $a = $a + 5;
    echo $a; // 15
    echo "<br>";
    $a -= 3; // $a = $a - 3;
    echo $a; // 12
    echo "<br>";
    $a *= 2; // $a = $a * 2;
    echo $a; // 24
    echo "<br>";
    $a /= 4; // $a = $a / 4;
    echo $a; // 6
    echo "<br>";
    $a %= 5; // $a = $a % 5;
    echo $a; // 1
    echo "<br>";
    $a **= 3; // $a = $a ** 3;
    echo $a; // 1
    echo "<br>";
    ?>
    <p style='text-decoration: underline;'> Comparison Operators(b = 5):</p>
    <?php
    $b = 5;
    if ($a == $b) { //!=, >, <, >=, <=, ||, &&
        echo "a is equal to b";
    } else {
        echo "a is not equal to b";
    }
    echo "<br>";
    //Increment and Decrement Operators
    $c = 10;
    echo $c++; // 10 (post-increment) a $c értéke 11 lesz a következő sorban de 10 íródik ki
    echo "<br>";
    echo ++$c; // 12 (pre-increment)
    echo "<br>";
    echo $c--; // 12 (post-decrement)
    echo "<br>";
    echo --$c; // 10 (pre-decrement)
   ?>

</body>
</html>