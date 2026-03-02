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
    $bool = true;
    $a = 1;
    $b = 4;

    if (!$bool) { //ha a bool hamis, akkor true lesz a feltétel, és kiírja a true-t
        echo "true";
    } else {
        echo "false";
    }
    echo "<br>"; //új sor
    if ($a < $b) { //ha a < kisebb, akkor true lesz a feltétel, és kiírja a true-t
        echo "if: true";
    }else if ($a > $b) { //ha a > nagyobb, akkor true lesz a feltétel, és kiírja a true-t
        echo "else if: true";
    }else {
        echo "else: false";
    }
    //if ($a < $b && !$bool)

    echo "<br>";
    switch ($a) { //switch esetén a változó értékét hasonlítja össze a case-ek értékével, és ha talál egyezést, akkor végrehajtja a case-ben lévő kódot
        case 1:
            echo "case 1";
            break;
        case 2:
            echo "case 2";
            break;
        default:
            echo "default";
    }

    $result = match ($a) { //match esetén a változó értékét hasonlítja össze a case-ek értékével, és ha talál egyezést, akkor visszaadja a case-ben lévő értéket
        1, 3, 5 => "case 1",
        2 => "case 2",
        default => "default"
    }; //match esetén kell a pontosvessző, mert a match egy értékadó kifejezés, és a változó értékét adja vissza
    
    echo "<br>";
    echo $result;
    ?>
</body>
</html>