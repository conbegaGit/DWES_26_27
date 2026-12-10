<?php

    if (!isset($_GET["precio"])){
        echo "Falta el parámetro precio<br>";
    }

    elseif (!isset($_GET["descuento"])){
        echo "Falta el parámetro descuento<br>";
    }

    /*elseif (empty($_GET["precio"])){
        echo "El parámetro precio esta vacío<br>";
    }

    elseif (empty($_GET["descuento"])){
        echo "El parámetro descuento esta vacío<br>";
    }*/

    elseif (!is_numeric($_GET["precio"])){
        echo "ERROR: El precio debe ser numérico<br>";
    }
    elseif (!is_numeric($_GET["descuento"])){
        echo "ERROR: El descuento debe ser numérico<br>";
    }

    elseif ($_GET["precio"] <= 0){
        echo "ERROR: El precio debe ser mayor que cero<br>";
    }

    elseif ($_GET["descuento"] <= 0 || $_GET["descuento"] > 100){
        echo "ERROR: Descuento fuera de rango<br>";
    }


    else{
        $precio = $_GET["precio"];
        $descuento = $_GET["descuento"];
        $precioFinal = $precio - ($precio * ($descuento / 100));
        $importeDesc = $precio * ($descuento / 100);

        echo "<h2>Resultado de la compra:</h2>";
        echo "Precio original: $precio<br>";
        echo "Porcentaje de descuento: $descuento%<br>";
        echo "Importe descontado: " . $importeDesc . "<br>";
        echo "<strong>Precio final: $precioFinal<br></strong>";
    }