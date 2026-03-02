<?php
//var_dump($_SERVER["REQUEST_METHOD"]); megmutatja, hogy a form milyen method-al lett elküldve, jelen esetben post-al
if($_SERVER["REQUEST_METHOD"] == "POST"){
    /*ez az if feltétel azért fontos, mert így csak akkor hajtódik végre a benne lévő kód, ha a form valóban post
    method-al lett elküldve, így elkerülhetjük, hogy a kód akkor is lefusson, amikor az oldal első
    alkalommal betöltődik, vagy amikor a form get method-al lett elküldve.*/
    $firstname = htmlspecialchars($_POST["firstname"]); /*a htmlspecialchars() függvény azért fontos, mert
    megakadályozza a XSS támadásokat, így ha a felhasználó rosszindulatú kódot próbálna meg beilleszteni
    a form mezőbe, akkor azt a htmlspecialchars() függvény le fogja kezelni, és nem fog végrehajtódni a kód. Hasonló
    függvény az htmlentities()*/
    $lastname = htmlspecialchars($_POST["lastname"]);
    $favouritepet = htmlspecialchars($_POST["favouritepet"]);

    if (empty($firstname) || empty($lastname) || empty($favouritepet)){
        header("Location: ../index.php?error=emptyfields"); 
        /*ez a header() függvény azért fontos, mert így ha a form mezői üresek maradnak, akkor visszairányítja a felhasználót az index.php oldalra, és egy error paramétert is átad neki, amivel jelezhetjük, hogy mi volt a hiba oka. Ez egy jó gyakorlat, hogy elkerüljük a hibás adatküldést és javítsuk a felhasználói élményt.*/
        exit(); /*ez az exit() függvény azért fontos, mert így megakadályozza, hogy a további kód végrehajtódjon, amikor a form mezői üresek maradnak, így elkerülhetjük, hogy a hibás adatküldés miatt további problémák merüljenek fel.*/
    }

    echo "<h1>A \"submitted\" adatok a form-ból</h1>";
    echo "Hello " . $firstname . " " . $lastname . ", your favourite pet is a: " . $favouritepet;

    header("Location: ../index.php"); 
    /*ez a header() függvény azért fontos, mert így a form elküldése
    után visszairányítja a felhasználót az index.php oldalra, így elkerülhetjük, hogy a form adatai újra elküldésre
    kerüljenek, amikor a felhasználó frissíti az oldalt, vagy visszalép az előző oldalra. Ez egy jó gyakorlat, hogy
    elkerüljük a duplikált adatküldést és javítsuk a felhasználói élményt.*/
}

else {
    header("Location: ../index.php"); 
    /*ez a header() függvény azért fontos, mert így ha valaki megpróbálja közvetlenül elérni a formhandler.php fájlt
    a böngészőben, akkor visszairányítja őt az index.php oldalra, így elkerülhetjük, hogy a
    formhandler.php fájl közvetlenül elérhető legyen, és megakadályozhatjuk a rosszindulatú
    hozzáférést.*/
}
 