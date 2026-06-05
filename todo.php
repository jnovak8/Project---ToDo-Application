<?php
$xmlFile = 'todo.xml';
$xml = simplexml_load_file($xmlFile);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Postavljanje podataka iz XML-a u varijable
    $naslov = trim($_POST['naslov'] ?? '');
    $opis = trim($_POST['opis'] ?? '');
    $prioritet = trim($_POST['prioritet'] ?? 'nisko');
    $datum = trim($_POST['datum'] ?? date('Y-m-d'));

    // Dodavanje novog zadatka - spremanje u XML
    if ($naslov !== '') {
        $id = 1;

        foreach ($xml->todo as $todo) {
            $id++;
        }

        $novi = $xml->addChild('todo');
        $novi->addAttribute('id', $id);
        $novi->addChild('naslov', $naslov);
        $novi->addChild('opis', $opis);
        $novi->addChild('prioritet', $prioritet);
        $novi->addChild('datum', $datum);
        $novi->addChild('gotovo', 'false');

        $xml->asXML($xmlFile);
        header("Location: todo.php?success=1");
        exit;
    }

    // Završavanje zadatka - uklanjanje iz XML-a
    if (isset($_POST['complete_id']) && file_exists($xmlFile)) {
        $completeId = trim($_POST['complete_id']);
        if ($completeId !== '') {
            $todoToRemove = $xml->xpath("//todo[@id='$completeId']");
            if (!empty($todoToRemove)) {
                $dom = dom_import_simplexml($todoToRemove[0]);
                $dom->parentNode->removeChild($dom);
                $xml->asXML($xmlFile);
            }
            header('Location: todo.php?success=2');
            exit;
        }
    }
}

$xml = simplexml_load_file($xmlFile);
?>
<!DOCTYPE html>
<html lang="hr">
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
    <h2>Todo Lista</h2>
    <p>Ovdje se nalazi lista todo zadataka učitana iz XML dokumenta.</p>

    <?php if (isset($_GET['success'])) { ?>
      <?php if ($_GET['success'] == 1) { ?>
        <div class="success">Novi zadatak uspješno dodan.</div>
      <?php } ?>

      <?php if ($_GET['success'] == 2) { ?>
        <div class="success">Zadatak je maknut sa liste.</div>
      <?php } ?>
    <?php } ?>

    <?php foreach ($xml->todo as $todo) { ?>
      <div class="todo-item">
        <h3><?php echo $todo->naslov; ?></h3>
        <p><?php echo $todo->opis; ?></p>
        <p>
          <span class="priority">
            <?php echo $todo->prioritet; ?>
          </span>
        </p>
        <p><strong>Datum:</strong> <?php echo $todo->datum; ?></p>
        <p><strong>Status:</strong> <?php echo $todo->gotovo; ?></p>

        <form method="post" action="todo.php">
          <input type="hidden" name="complete_id" value="<?php echo $todo['id']; ?>">
          <button type="submit">Označi kao dovršeno</button>
        </form>
      </div>
    <?php } ?>

    <h2>Dodaj Novi Todo Zadatak</h2>
    <form method="post" action="todo.php">
      <label>Naslov</label>
      <input type="text" name="naslov" required>

      <label>Opis</label>
      <textarea name="opis"></textarea>

      <label>Prioritet</label>
      <select name="prioritet">
        <option value="visoko">Visoko</option>
        <option value="srednje">Srednje</option>
        <option value="nisko">Nisko</option>
      </select>

      <label>Datum</label>
      <input type="date" name="datum" value="<?php echo date('Y-m-d'); ?>">

      <button type="submit">Dodaj</button>
    </form>
  </main>

  <footer>
    <p>Jan Novak @ 2026</p>
  </footer>
</body>
</html>