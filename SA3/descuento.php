<?php
    //comprobar que se han recibido los dos parametros
    if (!isset($_GET["precio"])){
        echo "Error: falta parametro precio";
    }else if (!isset($_GET["descuento"])){
        echo "Error: falta parametro descuento";

    //comprobar que los parametros no estan vacios
    }else if ($_GET["precio"] === ""){
        echo "Error: precio vacio";
    }else if ($_GET["descuento"] === ""){
        echo "Error: descuento vacio";
    
    //comprobar que los parametros son numericos
    }else if (!is_numeric($_GET["precio"])){
        echo "Error: precio debe ser numerico";
    }else if (!is_numeric($_GET["descuento"])){
        echo "Error: descuento debe ser numerico";

    //comprobar que el precio es mayor que 0 y el descuento es mayor que 0 y menor que 100
    }else if ($_GET["precio"] <= 0){
        echo "Error: precio debe ser mayor que 0";
    }else if ($_GET["descuento"] <= 0 || $_GET["descuento"] >= 100){
        echo "Error: descuento debe ser mayor que 0 y menor que 100";
    
    //si todo es correcto, calcular y mostrar el precio final
    }else{
        $precio = $_GET["precio"];
        $descuento = $_GET["descuento"];
        $importe_descontado = ($precio * $descuento) / 100;
        $precio_final = $precio - $importe_descontado;
        echo "Precio original: " . $precio . "€<br>";
        echo "Porcentaje de descuento: " . $descuento . "%<br>";
        echo "Importe descontado: " . $importe_descontado . "€<br>";
        echo "Precio final: " . $precio_final . "€<br>";
    }
?>