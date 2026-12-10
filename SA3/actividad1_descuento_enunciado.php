<?php

    /*
    Crea un ficero php llamado descuento.php que reciba mediante parámetros GET los siguientes datos:
    - precio: precio original de un producto 
    - descuento: porcentaje de descuento que se quiere aplicar. 

    El programa debe comprobar: 
    1. Que se han recibido los dos parámetros
    2. Que ninguno de los parámetros está vacío
    3. Qué ambos valores son numéricos
    4. Que el precio es mayor que cero
    5. Que el descuento está comprendido entre 0 y 100 

    Si los datos son correctos, debe calcular y mostrar: 
    - El precio original
    - El porcentaje de descuento
    - El importe descontado
    - El precio final que debe pagar el cliente 

    => Si algún dato no es correcto, debe mostrar un mensaje de error indicando el problema

    Indica el listado de Pruebas que se deben realizar

    URL o parámetros                    Resultado esperado
    ?precio=80&descuento=15             Precio final: 68€
    ?precio=abc&descuento=15            Error: El precio no es un valor numérico    
    ?precio=80&descuento=abc            Error: El descuento no es un valor numérico  
    ?precio=80                          Error: falta el parametro descuento 
    ?precio=0&descuento=15              Error: El precio debe ser mayor que cero   
    ?precio=80&descuento=120            Error: El descuento fuera de rango 

    */

?>




