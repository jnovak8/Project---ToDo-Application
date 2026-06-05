<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$weatherClass = 'weather-cloudy'; // default

$latitude = 45.8150;
$longitude = 15.9819;

$url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current=weather_code";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

if ($response !== false) {
    $data = json_decode($response, true);

    if (isset($data['current']['weather_code'])) {
        $code = (int)$data['current']['weather_code'];

        if ($code == 0 || $code == 1) {
            $weatherClass = 'weather-sunny';
        } elseif (in_array($code, [51, 53, 55, 61, 63, 65, 80, 81, 82])) {
            $weatherClass = 'weather-rainy';
        } else {
            $weatherClass = 'weather-cloudy';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jednostavna ToDo aplikacija</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo htmlspecialchars($weatherClass); ?>">
  <header>
    <h1>Jednostavna ToDo aplikacija</h1>
  </header>
  <nav>
    <a href="index.php">Početna</a>
    <a href="todo.php">Todo Lista</a>
    <a href="contact.php">Kontakt</a>
  </nav>

  <main>
    <h2>Dobrodošli</h2>
    <p>Ovo je vrlo jednostavna PHP web aplikacija za upravljanje svakodnevnim todo zadacima.</p>
    <p>Aplikacija ima tri stranice: početna stranica s kratkim uvodom, stranica za kontakt s kartom i kontakt podacima, i stranica za todo zadatke gdje se zadaci učitavaju iz XML dokumenta.</p>
    <p>Na početnoj stanici, aplikacija radi jednostavan REST API poziv, koji dohvaća trenutnu vremensku prognozu te sukladno tome mijenja boju pozadine.</p>
    <p>Na stranici za todo zadatke, korisnici mogu pregledati postojeće zadatke i dodati nove, koji se zatim spremaju izravno u XML datoteku.</p>
  </main>

  <footer>
    <p>Jan Novak @ 2026</p>
  </footer>
</body>
</html>