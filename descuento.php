<?php
    // http://localhost:3000/SA3/descuento.php?precio=80&descuento=15


    //comprobamos que se han recibido los dos parámetros
    if (!isset($_GET["precio"]) || !isset($_GET["descuento"])) {
        echo "Error: faltan parámetros. Debes indicar el precio y el descuento.";
    } 

    //comprobamos que los parámetros no están vacíos 
    elseif (empty($_GET["precio"]) || $_GET["precio"] === "" || $_GET["descuento"] === "") {
        echo "Error: los parámetros no pueden estar vacíos."; 
    } 

    //comprobamos que los dos valores son numéricos 
    elseif (!is_numeric($_GET["precio"]) || !is_numeric($_GET["descuento"])) {
        echo "Error: los parámetros deben ser valores numéricos.";
    }

    //comprobamos que el precio sea mayor que cero 
    elseif ($_GET["precio"] <= 0) {
        echo "Error: el precio debe ser mayor que cero."; 
    } 

    //comprobamos que el descuento esté entre 0 y 100 
    elseif ($_GET["descuento"] < 0 || $_GET["descuento"] > 100) {
        echo "Error: el descuento debe estar entre 0 y 100"; 
    } 
    else {
        //recogemos los valores 
        $precio = $_GET["precio"]; 
        $descuento = $_GET["descuento"];

        //calculamos el impoete del descuento 
        $importeDescuento = $precio * $descuento / 100; 

        //calculamos el precio final 
        $precioFinal = $precio - $importeDescuento; 

        //mostramos los resultados 
        echo "<h2>Resultado de la compra</h2>"; 
        echo "Precio original: " . number_format($precio, 2) . " €<br>";
        echo "Descuento aplicado: " . $descuento . " %<br>";
        echo "Importe descontado: " . number_format($importeDescuento, 2) . " €<br>";
        echo "Precio original: " . number_format($precio, 2) . " €<br>";
        echo "<strong>Precio final: " . number_format($precioFinal, 2) . " €</strong>";

    }
?>

