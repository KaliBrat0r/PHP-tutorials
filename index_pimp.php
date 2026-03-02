<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Mesterkurzus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        /* A kártya dizájn */
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 25px;
            border-left: 5px solid #ccc; /* Alapértelmezett szegély */
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .card h3 {
            margin-top: 0;
            color: #444;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        /* Kód/Eredmény kiemelés */
        .result {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            border: 1px solid #e9ecef;
            color: #d63384; /* PHP lila szín */
        }
        /* Űrlap stílusok */
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 20px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button[type="submit"] {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button[type="submit"]:hover {
            background-color: #45a049;
        }
        label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card" style="border-left-color: #6c757d;">
        <h3>👋 Kezdeti lépések és HTML beágyazás</h3>
        
        <p>Hagyományos kiíratás:</p>
        <div class="result">
            <?php
                echo "Hello World! ";
                echo "Hello World másodszor"; 
            ?>
        </div>

        <p>Feltételes HTML blokk:</p>
        <div class="result">
            <?php if (true) { ?>
                <span>Ez a szöveg csak akkor látszik, ha a feltétel igaz (most true).</span>
            <?php } ?>
        </div>

        <p>Inline (soron belüli) PHP:</p>
        <div class="result">
            Ez egy <?php echo "nagyszerű"; ?> bekezdés! <br>
            <?php echo "Ez pedig szintén egy bekezdés."; ?>
        </div>
    </div>

    <div class="card" style="border-left-color: #e83e8c;">
        <h3>📦 Skalár típusok (Változók)</h3>
        <?php 
        // Változók definiálása
        $string = "John Doe";
        $int = 666;
        $float = 18.69;
        $bool = true;
        $name = $string;
        ?>
        
        <p>Név változó kiíratása:</p>
        <div class="result">
            Név: <?php echo $name; ?>
        </div>

        <p>Összefűzött adatok:</p>
        <div class="result">
            <?php 
            echo "Név: ". $string . " | Szám: " . $int ." | Méret: " . $float ." | Priusz: " . ($bool ? "Van" : "Nincs");
            ?>
        </div>
    </div>

    <div class="card" style="border-left-color: #20c997;">
        <h3>🍕 Tömbök (Arrays)</h3>
        <?php
        // Array type
        $pizzaList = array("sonkás pizza", "gombás pizza", "négysajtos pizza");
        $pizzaList_2 = ["csípős pizza", "hawaii pizza", "magyaros pizza"];
        ?>
        
        <p>Hagyományos tömb (implode):</p>
        <div class="result">
            <?php echo implode(", ", $pizzaList); ?>
        </div>
        
        <p>Rövid szintaxis tömb (implode):</p>
        <div class="result">
            <?php echo implode(", ", $pizzaList_2); ?>
        </div>
    </div>
    <!-- Szerver és globális változók -->
    <div class="card" style="border-left-color: #fd7e14;">
        <h3>🌐 Szerver és Globális változók</h3>
        <p>Hasznos rendszerinformációk:</p>
        <div class="result" style="font-size: 0.9em;">
            <strong>Root:</strong> <?php echo $_SERVER["DOCUMENT_ROOT"]; ?><br>
            <strong>Fájl:</strong> <?php echo $_SERVER["PHP_SELF"]; ?><br>
            <strong>Szerver:</strong> <?php echo $_SERVER["SERVER_NAME"]; ?><br>
            <strong>Metódus:</strong> <?php echo $_SERVER["REQUEST_METHOD"]; ?>
        </div>
    </div>

    <div class="card" style="border-left-color: #17a2b8;">
        <h3>📥 Bemeneti adatok (GET, SESSION)</h3>
        
        <p>URL paraméterek és Session:</p>
        <div class="result">
            GET 'name': <?php echo isset($_GET["name"]) ? $_GET["name"] : "<em>Nincs megadva</em>"; ?><br>
            GET 'eyecolor': <?php echo isset($_GET["eyecolor"]) ? $_GET["eyecolor"] : "<em>Nincs megadva</em>"; ?><br>
            
            <?php
            $_SESSION["username"] = "Jeevacation"; 
            ?>
            SESSION 'username': <strong><?php echo $_SESSION["username"]; ?></strong>
        </div>
        <p style="font-size: 0.8em; color: #666;">Tipp: Írd a böngésző címsorába a fájl neve után: <code>?name=Bela&eyecolor=kek</code></p>
    </div>

    <div class="card" style="border-left-color: #007bff;">
        <h3>1. If / Else (Feltételkezelés)</h3>
        <?php
        $ora = 14; 
        echo "A jelenlegi óra: <strong>$ora:00</strong><br><br>";
        if ($ora < 10) { echo "☕ Jó reggelt kívánok!"; } 
        elseif ($ora < 18) { echo "☀️ Szép napot!"; } 
        else { echo "🌙 Jó estét!"; }
        ?>
    </div>

    <div class="card" style="border-left-color: #28a745;">
        <h3>2. For Ciklus (Számláló)</h3>
        <?php
        echo "Számoljunk el 5-ig: ";
        for ($i = 1; $i <= 5; $i++) {
            echo "<strong>$i</strong> <span style='color:#ccc'>|</span> ";
        }
        ?>
    </div>

    <div class="card" style="border-left-color: #ffc107;">
        <h3>3. Foreach (Tömb bejárása)</h3>
        <ul>
        <?php
        $gyumolcsok = ["Alma", "Banán", "Cseresznye"];
        foreach ($gyumolcsok as $gyumolcs) {
            echo "<li>Finom <b>$gyumolcs</b></li>";
        }
        ?>
        </ul>
    </div>

    <div class="card" style="border-left-color: #dc3545;">
        <h3>4. While (Visszaszámlálás)</h3>
        <?php
        $szamlalo = 3;
        while ($szamlalo > 0) {
            echo "$szamlalo... ";
            $szamlalo--; 
        }
        echo "<strong>KILÖVÉS! 🚀</strong>";
        ?>
    </div>

    <div class="card" style="border-left-color: #6610f2;">
        <h3>5. Match (PHP 8.0+)</h3>
        <?php
        $erdemjegy = 5;
        $szoveges = match ($erdemjegy) {
            5 => "Jeles",
            4 => "Jó",
            default => "Egyéb",
        };
        echo "Osztályzat: $erdemjegy -> <em>$szoveges</em>";
        ?>
    </div>

    <div class="card" style="border-left-color: #343a40;">
        <h3>📝 Kapcsolat Űrlap</h3>
        <p>A lenti űrlap a <code>includes/formhandler.php</code>-ra küldi az adatokat POST metódussal.</p>
        
        <form action="includes/formhandler.php" method="post">
            <label for="firstname">Keresztnév (Firstname)</label>
            <input id="firstname" type="text" name="firstname" placeholder="Írd ide a keresztneved...">

            <label for="lastname">Vezetéknév (Lastname)</label>
            <input id="lastname" type="text" name="lastname" placeholder="Írd ide a vezetékneved...">

            <label for="favouritepet">Kedvenc állat?</label>
            <select id="favouritepet" name="favouritepet">
                <option value="none">Nincs</option>
                <option value="dog">Kutya 🐶</option>
                <option value="cat">Macska 🐱</option>
                <option value="bird">Madár 🐦</option>
            </select>

            <button type="submit">Küldés (Submit)</button>
        </form>
    </div>

</div> </body>
</html>