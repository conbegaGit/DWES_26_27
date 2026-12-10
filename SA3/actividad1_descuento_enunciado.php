<?php
/*

Crea un fichero php llamado descuento.php que reciba mediante parámetros GET los siguientes datos:
- precio: precio original de un producto.
- descuento: porcentaje de descuento que se quiere aplicar.

El programa debe comprobar:
1. Que se han recibido todos los datos.
2. Que ninguno de los parámetros está vacío.
3. Que ambos valores son numéricos.
4. Que el precio es mayor que cero.
5. Que el descuento está comprometido entre 0 y 100.

Si los datos son correctos, debe calcular y mostrar:
    - El precio original.
    - El porcentaje de descuento.
    - El importe descontado.
    - El precio final que debe pagar el cliente.

    
    =>Si algun dato no es correcto, debe mostrar un mensaje de error indicando el problema.

    Indica el listado de Pruebas qie se deben realizar

    URL o parámetros            Resultado esperado
    ?precio=80&descuento=15     Precio final: 68€
    ?precio=abc&descuento=15    Error: El precio debe ser numérico.
    ?precio=80&descuento=abc    Error: El descuento debe ser numérico.
    ?precio=80                  Error: Falta el parámetro descuento.
    ?precio=0&descuento=15      Error: El precio debe ser mayor que cero.
    ?precio=80&descuento=120    Error: Descuento fuera de rango
*/
?>