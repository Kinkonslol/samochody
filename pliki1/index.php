<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

   <div class="Blok-naglowkowy">
<h1>Serwis Konfiguracji samochodów</h1>
   </div>

   <div class="Blok-nawigacyjny">
<h2>Samochody</h2>
<h2>konfiggurator</h2>
<h2>Kontakt</h2>
   </div>

<div class="Blok-glowny">
<div class="Sekcja-lewa">
    <table class="tab">
       <?php
       $server = "localhost";
       $user = "root";
       $password = "";
       $dbname = "samochody";

       $conn = mysqli_connect($server, $user, $password, $dbname);

       $query = 'SELECT pojazdy.marka, pojazdy.model, kolory.nazwa, pojazdy.cena FROM `pojazdy` JOIN kolory ON pojazdy.id = kolory.id WHERE model = "alfa"';
       $wynik = mysqli_query($conn, $query);
       while($wiersz = mysqli_fetch_array($wynik)) {
       echo "<tr> 
       <td>{$wiersz['marka']}</td>
       <td>{$wiersz['model']}</td>
       <td>{$wiersz['nazwa']}</td>
       <td>{$wiersz['cena']}</td>
       </tr>";
       }
              ?>
    </table>
</div>
<div class="Sekcja-srodkowa"></div>
<div class="Sekcja-prawa">
    <h3>111 222 444</h3>
    <img src="a3.png" alt="">
</div>
</div>

<div class="Blok-stopki">
<p>Stronę wykonal: Artem Romaniuk</p>
</div>

</body>
</html>