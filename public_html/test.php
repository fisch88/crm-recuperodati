<?php
// Inizio del file PHP

// Imposta il fuso orario, se necessario
date_default_timezone_set('Europe/Rome');

// Ottieni la data e l'ora attuali
$currentDateTime = date("Y-m-d H:i:s");
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test PHP - Data e Ora Attuali</title>
</head>
<body>
    <h1>Test della Funzione Date in PHP</h1>
    <p>La data e l'ora attuale sono: <?php echo $currentDateTime; ?></p>
</body>
</html>
