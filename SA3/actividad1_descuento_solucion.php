<?php

//http://localhost:3000/SA3/actividad1_descuento_solucion.php?precio=80&descuento

//Comprobamos que se han recibido los parámetros
if(!isset($_GET["precio"]) || !isset($_GET["descuento"])){
    echo "Error: Faltan parámetros. Debes indicar el precio y el descuento.";
}

//Comprobamos que los parámetros no están vacíos
elseif(empty($_GET["precio"]) || $_GET["precio"] === "" || $_GET["descuento"] === ""){
    echo "Error: Los parámetros no pueden estar vacíos.";
}

//Comprobamos que los 2 valores son numéricos
elseif(!is_numeric($_GET["precio"]) || !is_numeric($_GET["descuento"])){
    echo "Error: Los parámetros deben ser numéricos.";
}

//Comprobamos que el precio sea mayor que cero
elseif($_GET["precio"] <= 0){
    echo "Error: El precio debe ser mayor que cero.";
}

//Comprobamos que el descuento esté entre 0 y 100
elseif($_GET["descuento"] < 0 || $_GET["descuento"] > 100){
    echo "Error: El descuento debe estar entre 0 y 100.";
}

else{
    //recogemos los valores
    $precio = $_GET["precio"];
    $descuento = $_GET["descuento"];

    //Calculamos el importe del descuento
    $importeDescuento = $precio * ($descuento /100);

    //Calculamos el precio final
    $precioFinal = $precio - $importeDescuento;

    //Mostramos los resultados
    echo "<h2>Resultado de la compra</h2>";
    echo "Precio original: " .number_format($precio, 2). "€<br>";
    echo "Descuento aplicado: " .$descuento. "%<br>";
    echo "Importe descontado: " .number_format($importeDescuento,2). "€<br>";
    echo "Precio original: " .number_format($precio, 2). "€<br>";
    echo "<strong>Precio final: " .number_format($precioFinal, 2). "€</strong>";
    }
?>