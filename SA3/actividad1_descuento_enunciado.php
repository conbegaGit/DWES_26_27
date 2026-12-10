<?php

if (!isset($_GET['precio'])) {
    echo "Error: No se ha recibido el precio";

}else if (!isset($_GET['descuento'])) {
    echo "Error: No se ha recibido el descuento";

}else if (trim($_GET['precio']) === '') {
    echo "Error: El precio no puede estar vacío";

}else if (trim($_GET['descuento']) === '') {
    echo "Error: El descuento no puede estar vacío";

}else if (!is_numeric($_GET['precio'])) {
    echo "Error: El precio no es un valor numérico";

}else if (!is_numeric($_GET['descuento'])) {
    echo "Error: El descuento no es un valor numérico";

}else if ($_GET['precio'] <= 0) {
    echo "Error: El precio debe ser mayor que 0";

}else if ($_GET['descuento'] < 0 || $_GET['descuento'] > 100) {
    echo "Error: El descuento debe estar entre 0 y 100";

}else {

    $precio = $_GET['precio'];
    $descuento = $_GET['descuento'];
    $importeDescontado = $precio * ($descuento / 100);
    $precioFinal = $precio - $importeDescontado;
    echo "Precio original: $precio <br>";
    echo "Porcentaje de descuento: $descuento% <br>";
    echo "Importe descontado: $importeDescontado <br>";
    echo "Precio final: $precioFinal";

}

/*
Reciba mediante GET los siguientes datos:
- precio: precio de un producto.
- descuento: porcentaje de descuento a aplicar.

El programa debe comprobar:
1. Que se han recibido los dos parametros.
2. Que ninguno de los parametros esta vacío.
3. Que ambos valores son numéricos.
4. Que el precio es mayor que 0.
5. Que el descuento esta comprendidod entre 0 y 100.

Si los datos son correctos, debe calcular y mostrar:
- El precio original.
- El porcentaje de descuento.
- El importe descontado.
- El precio final.

Si algun dato no es correcto, debe mostrar un mensaje de error indicando el motivo.

Indica el listado de Pruebas que se deben realizar:
URL o parametros a probar   Resultado esperado
?precio=80&descuento=15   Precio final: 68
?precio=abc&descuento=15   Error: El precio no es un valor numérico
?precio=80&descuento=abc   Error: El descuento no es un valor numérico
?precio=80                 Error: No se ha recibido el descuento
?precio=0&descuento=15    Error: El precio debe ser mayor que 0
?precio=80&descuento=120  Error: El descuento debe estar entre 0 y 100
*/


