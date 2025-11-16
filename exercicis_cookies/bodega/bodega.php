<?php
// Si el formulario se ha enviado
if (isset($_POST['edad']) && isset($_POST['idioma']) && isset($_POST['moneda'])) {
    
    setcookie("majoredat", $_POST['edad'], time() + 86400);
    setcookie("idioma", $_POST['idioma'], time() + 86400);
    setcookie("moneda", $_POST['moneda'], time() + 86400);

    header("Location: info.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bodega</title>
</head>
<body>

<h2>Configuració inicial</h2>

<form method="post">

    Ets major d'edat?<br><br>
    <input type="radio" name="edad" value="si" required> Sí<br>
    <input type="radio" name="edad" value="no" required> No<br><br>

    Idioma:<br><br>
    <select name="idioma" required>
        <option value="cat">Català</option>
        <option value="esp">Español</option>
        <option value="eng">English</option>
    </select><br><br>

    Moneda:<br><br>
    <select name="moneda" required>
        <option value="eur">Euros</option>
        <option value="usd">Dòlars</option>
        <option value="gbp">Lliures</option>
    </select><br><br>

    <button type="submit">Enviar</button>
</form>

</body>
</html>
