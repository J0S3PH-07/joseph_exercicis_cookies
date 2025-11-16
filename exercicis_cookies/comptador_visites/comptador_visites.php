<?php
// Crear o aumentar contador
if (isset($_COOKIE['visites'])) {
    $visites = $_COOKIE['visites'] + 1;
} else {
    $visites = 1;
}

// Guardar cookie por 1 día
setcookie("visites", $visites, time() + 86400);

// Descuentos
$missatge = "";

if ($visites == 5) {
    $missatge = "Oferta exclusiva! Utilitza el codi BOTIGA20 per obtenir un 20% de descompte.";
}

if ($visites == 10) {
    $missatge = "Oferta exclusiva sols per a tu! Utilitza el codi BOTIGA50 per obtenir un 50% de descompte.";
}

// Si el usuario ha enviado su compra
if (isset($_POST['descompte'])) {
    $codi = $_POST['descompte'];

    if ($codi == "BOTIGA20") {
        $missatge = "Has aplicat un 20% de descompte.";
    } elseif ($codi == "BOTIGA50") {
        $missatge = "Has aplicat un 50% de descompte.";
    } else {
        $missatge = "Codi incorrecte.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comptador de visites</title>
</head>
<body>

<h2>Has visitat aquesta pàgina <?php echo $visites; ?> vegades.</h2>

<p><?php echo $missatge; ?></p>

<form method="post">
    Introdueix codi de descompte:<br><br>
    <input type="text" name="descompte">
    <button type="submit">Comprar</button>
</form>

</body>
</html>
