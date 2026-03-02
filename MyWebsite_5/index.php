<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //$fruits = array("apple", "banana", "orange");
    $fruits = ["apple", "banana", "orange"];
    print_r($fruits);
    echo "<br>";
    
    $fruits[] = "grape"; // Add "grape" to the end of the array
    print_r($fruits);
    echo "<br>";

    $fruits[3] = "banana"; // Update the value at index 3 to "banana"
    print_r($fruits);
    echo "<br>";

    //unset($fruits[2]); // Remove the element at index 2 echo $fruits[2]; // Output: Notice: Undefined offset: 2
    echo $fruits[2]. "<br>"; // Output: Notice: Undefined offset: 2
    
    array_splice($fruits, 2, 1); // Remove the element at index 2 and reindex the array $fruits[2] = banana; // Update the value at index 2 to "banana"
    print_r($fruits);
    echo "<br>". "-------------"."<br>";
    
    echo "Kulcsok";
    echo "<br>". "-------------"."<br>";
    $tasks = [
        "laundry" => "Daniel",
        "trah" => "Frida",
        "vacum" => "Basse",
        "dishes" => "Bella"
    ];
    echo "\$tasks". "<br>";
    
    echo $tasks["laundry"]."<br>";
    print_r($tasks);
    echo "<br>";

    sort($tasks);
    print_r($tasks); //összes tartalma az arraynek kiir "Array ( [laundry] => Daniel [trah] => Frida [vacum] => Basse [dishes] => Bella )"
    echo "<br>";

    $tasks["dusting"] = "Tara"; //új "asszociatív array elem
    print_r($tasks); 
    echo "<br>";
    
    echo "--------------". "<br>";
    echo "\$tasks_2". "<br>";
        $tasks_2 = [
        0 => "Daniel",
        1 => "Frida",
        2 => "Basse",
        3 => "Bella"
    ];

    echo $tasks_2[0]."<br>";
    print_r($tasks_2);
    echo "<br>";

    array_push($fruits, "mango"); //array végére rak egy elemet
    print_r($fruits);
    echo "<br>";

    array_splice($fruits,2, 0, "cherry"); //adat beszúrása specifikus helyre
    print_r($fruits);
    echo "<br>";
    array_splice($fruits,2, 0, $fruits); //adatOK beszúrása specifikus helyre, jelen esetben saját magát (array) szúrtuk be
    print_r($fruits);
    echo "<br>";

    echo "<br>" . "\$food with array()". "<br>";
    $food = [
        array("rice", "bread"),
        "banana", "cherry"
    ];
    echo $food[0][0];
    echo "<br>";
    echo $food[0][1];
    echo "<br>";
    echo $food[1];
    echo "<br>";

    echo "<br>" . "\$food with[]". "<br>";
    $food = [
        ["rice", "bread"],
        "banana", "cherry"
    ];
    echo $food[0][0];
    echo "<br>";
    echo $food[0][1];
    echo "<br>";
    echo $food[1];
    echo "<br>";
    echo $food[1][0];
    echo "<br>";
    //echo $food[0]; //hiba!!!
    //echo "<br>";
    echo "<br>". "Asszociactív arrray az arrayben:". "<br>";
    $food = [
        "fruits" => array("apple", "banana", "cherry"),
        "meat" => array("chicken", "fish"),
        "vegetables" => array("cucumber", "carrot"),
    ];

    echo $food["vegetables"][0];
    ?>
  
    <script async data-id="five-server" src="http://localhost:5500/fiveserver.js"></script>
</body>
</html>