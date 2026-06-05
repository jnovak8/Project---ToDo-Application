<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jednostavna ToDo aplikacija</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Jednostavna ToDo aplikacija</h1>
  </header>
  <nav>
    <a href="index.php">Početna</a>
    <a href="todo.php">Todo Lista</a>
    <a href="contact.php">Kontakt</a>
  </nav>
<main>

<h2>Kontakt</h2>
<p>Možete koristiti kartu ispod za pregled odabrane lokacije. Ova stranica može se koristiti kao osnovna kontakt sekcija za aplikaciju.</p>
<p>Email: jnovak@tvz.hr</p>
<p>Mobitel: +385 91 123 4567</p>
<p>Adresa: Borongajska cesta 83f, 10000, Zagreb</p>

<div class="map-container">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2780.943242836929!2d16.03994337560429!3d45.8123950710817!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4766787901c188bd%3A0xdb0035a356b8caa4!2sZnanstveno-u%C4%8Dili%C5%A1ni%20kampus%20Borongaj!5e0!3m2!1shr!2shr!4v1780236176167!5m2!1shr!2shr" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

</main>
  <footer>
    <p>Jan Novak @ 2026</p>
  </footer>
</body>
</html>