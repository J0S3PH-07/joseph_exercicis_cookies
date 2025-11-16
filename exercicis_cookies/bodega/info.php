<?php
// Leer cookies
$edad = $_COOKIE['majoredat'] ?? null;
$idioma = $_COOKIE['idioma'] ?? null;
$moneda = $_COOKIE['moneda'] ?? null;

// Redirigir si no existen
if (!$edad || !$idioma || !$moneda) {
    header("Location: bodega.php");
    exit();
}

// Si el usuario es menor
if ($edad == "no") {
    echo "No et podem vendre alcohol si ets menor d’edat.";
    exit();
}

// Precios base
$preu = 39;

// Conversión moneda
if ($moneda == "usd") $preu = $preu * 1.1;
if ($moneda == "gbp") $preu = $preu * 0.85;

// Idioma
if ($idioma == "cat") {
    echo "T’oferim el vi “Les Terrasses” a un preu de $preu ";
    echo ($moneda == "eur" ? "€" : ($moneda == "usd" ? "USD" : "GBP"));
}

if ($idioma == "esp") {
    echo "Te ofrecemos el vino “Les Terrasses” a un precio de $preu ";
    echo ($moneda == "eur" ? "€" : ($moneda == "usd" ? "USD" : "GBP"));
}

if ($idioma == "eng") {
    echo "We offer you the wine 'Les Terrasses' for $preu ";
    echo ($moneda == "eur" ? "EUR" : ($moneda == "usd" ? "USD" : "GBP"));
}
?>
