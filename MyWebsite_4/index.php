<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/main.css">
    <title>Document</title>
</head>
<body>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <input type="number" name="num01" placeholder="Number one" required>
        <select name="operator" id="">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="divide">/</option>
        </select>
        <input type="number" name="num02" placeholder="Number two" required>
        <button>Calculate</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $num1 = filter_input(INPUT_POST, "num01", FILTER_SANITIZE_NUMBER_FLOAT);
        $num2 = filter_input(INPUT_POST, "num02", FILTER_SANITIZE_NUMBER_FLOAT);
        $oper = htmlspecialchars($_POST["operator"]);

        $errors = false;

        // "0" már nem számít üresnek
        if ($num1 === null || $num2 === null || $num1 === '' || $num2 === '') { // "===" használata a pontos összehasonlításhoz (típus és érték)
            echo "<p class='calc-error'>Please fill in all fields!</p>";
            $errors = true;
        }

        // csak akkor ellenőrizzük tovább, ha még nincs hiba
        if (!$errors && (!is_numeric($num1) || !is_numeric($num2))) {
            echo "<p class='calc-error'>Please enter valid numbers!</p>";
            $errors = true;
        }

        // nullával osztás csak akkor, ha számok már rendben vannak
        if (!$errors && $oper == "divide" && $num2 == 0) {
            echo "<p class='calc-error'>Cannot divide by zero!</p>";
            $errors = true;
        }

        if (!$errors) {
            $value = 0;

            switch ($oper) {
                case "add":
                    $value = $num1 + $num2;
                    break;
                case "subtract":
                    $value = $num1 - $num2;
                    break;
                case "multiply":
                    $value = $num1 * $num2;
                    break;
                case "divide":
                    $value = $num1 / $num2;
                    break;
                default:
                    echo "<p class='calc-error'>Something went wrong!</p>";
                    $errors = true;
            }

            if (!$errors) {
                echo "<p class='calc-result'>Result: $value</p>";
            }
        }
    }
    ?>
</body>
</html>
