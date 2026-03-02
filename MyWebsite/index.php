<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "Hello World!";
        echo "Hello World;"; //no need for semicolon if it's the last statement in the block
    ?>

    <?php if (true) { ?>
        <p>Some HTML text.</p>
    <?php } ?>

    <p>This is an <?php echo "awesome"; ?> paragraph!</p>
    <?php echo "This is also paragraph!"; ?>
    <!-- Standard html comment -->
    
    <?php 
    //Scalar types
    $string = "Big Dick John";
    $int = 666;
    $float = 18.69;
    $bool = true;
    $name = $string;
    ?>
    <p> Name: <?php echo $name; ?> </p>
    <p><?php 
    echo "name: ". $string . " number: " . $int ." size: " . $float ." criminal record: " . ($bool ? "Have" : "Do not have");
    ?></p>

    <?php
    //Array type
    $epsteinList = array("white pizza", "black pizza", "asian pizza");
    $epsetinList_2 = ["skinny white pizza", "chubby black pizza", "fat asian pizza"];
    ?>
    <p><?php echo "Epstein list: " . implode(", ", $epsteinList); ?></p>
    <p><?php echo "Epstein list detailed: " . implode(", ", $epsetinList_2); ?></p>

    <!-- Object type
     $object = new Pizza();

     Default values:
     $string = "";
     $int = 0;
     $float = 0;
     $bool = false;
     $array = [];
     $object = null;
    -->

    <?php
    echo $_SERVER["DOCUMENT_ROOT"];
    echo "<br>";
    echo $_SERVER["PHP_SELF"];
    echo "<br>";
    echo $_SERVER["SERVER_NAME"];
    echo "<br>";
    echo $_SERVER["REQUEST_METHOD"];
    echo "<br>";
    ?>

    <?php
    echo $_GET["name"]; //http://localhost/MyWebsite/index.php?name=Big%20Dick%20John&eyecolor=black a címben adhatunk értéketa két cimkének, GET segítségével kinyerhetjük
    echo "<br>";
    echo $_GET["eyecolor"];
    echo "<br>";
    echo $_REQUEST["name"]; //$_REQUEST egyesíti a GET, POST és COOKIES értékeket, ha mindkettőben van "name" kulcs, akkor a POST érték fog megjelenni
    //$_GET és $_POST különböző helyeken tárolja az adatokat, a GET a URL-ben, a POST pedig a HTTP kérés törzsében
    //echo $_FILES["file"]["name"]; //fájl feltöltésekor használható, a "file" a formban megadott input name értéke, a "name" pedig a fájl neve
    //echo $_COOKIE["username"]; //cookie értékének lekérése, a "username" a cookie neve
    echo "<br>";
    $_SESSION["username"] = "Jeevacation"; //session értékének beállítása, a "username" a session kulcsa, "Jeevacation" pedig az érték
    echo $_SESSION["username"]; //session értékének lekérése, a "username" a session kulcsa
    //$_ENV[""]; //környezeti változók lekérése, a "" helyére a környezeti változó neve kerül
    ?>
    <!--Formok: GET és POST módszer-->  
    <p></p>

    <hr> <h3>Vezérlési szerkzetek:</h3>

    <?php
    // 1. IF / ELSE
    echo "<strong>1. IF próba:</strong> ";
    $ora = 14;
    if ($ora < 18) {
        echo "Nappal van ($ora óra).";
    } else {
        echo "Este van.";
    }
    echo "<br><br>";

    // 2. FOR CIKLUS
    echo "<strong>2. FOR ciklus:</strong> ";
    for ($i = 1; $i <= 5; $i++) {
        echo $i . " "; // Csak a szám és egy szóköz
    }
    echo "<br><br>";

    // 3. FOREACH CIKLUS
    echo "<strong>3. FOREACH ciklus:</strong> ";
    $elemek = ["Alma", "Banán", "Körte"];
    foreach ($elemek as $elem) {
        echo $elem . ", ";
    }
    echo "<br><br>";

    // 4. WHILE CIKLUS
    echo "<strong>4. WHILE ciklus:</strong> ";
    $szamlalo = 3;
    while ($szamlalo > 0) {
        echo $szamlalo . "... ";
        $szamlalo--;
    }
    echo "START!";
    echo "<br><br>";

    // 5. SWITCH
    echo "<strong>5. SWITCH:</strong> ";
    $szin = "zöld";
    switch ($szin) {
        case "zöld": echo "Mehetsz"; break;
        case "piros": echo "Állj"; break;
        default: echo "Ismeretlen";
    }
    echo "<br><br>";

    // 6. MATCH (PHP 8+)
    echo "<strong>6. MATCH:</strong> ";
    $jegy = 5;
    echo match ($jegy) {
        5 => "Jeles",
        4 => "Jó",
        default => "Egyéb"
    };
    ?>

    <hr>

    <main> 
    <form action="includes/formhandler.php" method="post">
        <label for="firstname">Firstname?</label>
        <input id="firstname" type="text" name="firstname" placeholder="Firstname ... ">

        <label for="lastname">Lastname?</label>
        <input id="lastname" type="text" name="lastname" placeholder="Lastname ... ">

        <label for="favouritepet">Favourite Pet?</label>
        <select id="favouritepet" name="favouritepet">
            <option value="none">None</option>
            <option value="dog">Dog</option>
            <option value="cat">Cat</option>
            <option value="bird">Bird</option>
        </select>

        <button type="submit">Submit</button>
    </form>
    </main>

</body>
</html>