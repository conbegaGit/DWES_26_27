<?php
/*
Crea un fichero llamado descuento.php que recibaa mediante parametos GET los siguentes datos
-Precio: precio original del producto
-Descuento: porcentaje de descuento a aplicar

El programa debe comprobar:
1.Que se han recibido los dos parametros.
2.Que niunguno de los dos parametros es vacio.
3.Que ambos valores son numericos.
4.Que el precio es mayor que 0
5.Que el descuento es mayor que 0 y menor que 100

Si los datos son correctos, debe calcular y mostrar:
- El precio original
- El porcentaje de descuento
- El importe descontado
- El precio final

=> Si algun dato no es correcto, debe mmostrar un mensaje de error indicando el problema.

Indicael listasdo de Pruevas que se deben realizar 

URL o parmetros             Resultado esperado
?precio=80&descuento=15     Precio final: 68€
?precio=abc&descuento=15    Error: Precio debe ser numerico
?precio=80&descuento=abc    Error: Descuento debe ser numerico
?precio=80                  Error: falta parametro descuento
?precio=0&descuento=15      Error: Precio debe ser mayor que 0
?precio=80&descuento=120    Error: Descuento debe ser mayor que 0 y menor que 100

*/