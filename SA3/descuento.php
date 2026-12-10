<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descuento</title>
</head>
<body>
    <?php
    //http://localhost:3000/SA3/descuento.php?precio=80&descuento=15
    
    if (!isset($_GET["precio"]) && !isset($_GET["descuento"])) {
        echo "Error: Falta algún parámetro.";
    } 
    
    else if (empty($_GET["precio"]) || empty($_GET["descuento"])){
        echo "Error: Falta algún parámetro.";
    }

    else if (!is_numeric($_GET["precio"]) || !is_numeric($_GET["descuento"])){
        echo "Error: Los parámetros deben ser numéricos.";
    }

    else if ($_GET["precio"] < 0){
        echo "Error: El precio tiene que ser mayor que 0.";
    }

    else if ($_GET["descuento"] < 0 || $_GET["descuento"] > 100){
        echo "Error: El descuento tiene que estar entre 0 y 100.";
    }

    else {
        echo "El precio original es: " . $_GET["precio"] . " €<br>"; 
        echo "El porcentaje de descuento es: " . $_GET["descuento"] . " %<br>";
        echo "El importe del descuento es: " . ($_GET["precio"] * ($_GET["descuento"] / 100)) . " €<br>";
        echo "El precio final es: " . ($_GET["precio"] - ($_GET["precio"] * ($_GET["descuento"] / 100))) . " €<br>";
    }
    ?>
</body>
</html>