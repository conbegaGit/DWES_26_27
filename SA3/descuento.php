<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad1 Precios y descuentos</title>
</head>
<body>
    <?php
        $error = false;
        // http://localhost:3001/DWES_26_27/SA3/descuento.php?precio=50?descuento=15
        if (!isset($_GET["precio"]) && !isset($_GET["descuento"])){
            echo "Error, falta alguno de los parametros<br>";
            $error = true;
        }
        if (empty($_GET["precio"]) || empty($_GET["descuento"])){
            echo "Error, algun parametro esta vacio<br>";
            $error = true;
        }
        if (!is_numeric($_GET["precio"]) || !is_numeric($_GET["descuento"])){
            echo "Error, no son valores numericos<br>";
            $error = true;
        }
        if ($_GET["precio"] < 0) {
            echo "Error, el precio no puede ser negativo<br>";
            $error = true;
        }
        if (0 > $_GET["descuento"] || $_GET["descuento"] > 100){
            echo "Error, el descuento tiene que ser un valor comprendido entre el 0 y el 100<br>";
            $error = true;
        }
        if(!$error){
            $precio = $_GET["precio"];
            $descuento = $_GET["descuento"];
            $descontado = $precio * $descuento/100;
            echo "Precio original: $precio €<br>";
            echo "El porcentaje de descuento: $descuento %<br>";
            echo "El importe descontado: $descontado €<br>";
            echo "El precio final: " . $precio - $descontado . " €<br>";
        }
    ?>
</body>
</html>