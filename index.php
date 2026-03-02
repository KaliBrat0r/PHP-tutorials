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
    <main>
        <form action="includes/formhandler.php" method="post"> <!-- ha get methodot
            használunk, akkor a form adatai a URL-ben fognak megjelenni, míg post
            method esetén a form adatai a HTTP kérés törzsében lesznek elküldve, így
            nem jelennek meg a URL-ben. Ezért a post method általában biztonságosabb
            és alkalmasabb érzékeny adatok küldésére, míg a get method inkább olyan
            esetekben használatos, amikor az adatok nem érzékenyek és szeretnénk,
            hogy könnyen megoszthatók legyenek a URL-ben. -->
            <?php /*
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="get">
            Ez csak egy példa, hogy a form action-jét hogyan lehet dinamikusan megadni,
            hogy mindig a saját magára mutasson. Ez hasznos lehet, ha ugyanazon az oldalon
            szeretnénk feldolgozni a form adatokat, és nem akarunk külön fájlt létrehozni a
            feldolgozásra,
            ugyanakkor veszélyes is lehet, ha nem megfelelően kezeljük a bemeneti adatokat,
            mivel a $_SERVER['PHP_SELF'] tartalmazhat rosszindulatú kódot, ha a URL-ben speciális
            karakterek vannak. Ezért fontos, hogy mindig használjunk htmlspecialchars()
            függvényt a $_SERVER['PHP_SELF'] értékének megjelenítésekor, hogy megakadályozzuk
            a XSS támadásokat.
            */ ?>
            <label for="firstname">Firstname?</label>
            <input required id="firstname" type="text" name="firstname" placeholder="Firstname ... "> <!-- a required attribútum azt jelenti, hogy a form 
            mező kitöltése kötelező, így a felhasználó nem tudja elküldeni a formot,
            amíg ezt a mezőt nem tölti ki. Ez egy jó gyakorlat, hogy elkerüljük az üres adatküldést és
             javítsuk a felhasználói élményt, de biztonsági módszerként alkalmatlan, ahhol kell a php error handle -->

            <label for="lastname">Lastname?</label>
            <input required id="lastname" type="text" name="lastname" placeholder="Lastname ... ">

            <label for="favouritepet">Favourite Pet?</label>
            <select required id="favouritepet" name="favouritepet">
            <option value="" selected disabled>Válassz egyet...</option>
            <option value="dog">Dog</option>
            <option value="cat">Cat</option>
            <option value="bird">Bird</option>
            </select>


            <button type="submit">Submit</button>
        </form>
    </main>

</body>
</html>