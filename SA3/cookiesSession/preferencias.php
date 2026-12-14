<?php

    // ---------------------------------------------
    // 1. CONFIGUACIÓN DE LAS COOKIES 
    // ---------------------------------------------
    

?>




<!DOCTYPE html>
<html>
    <head>
        <title>Formulario de login</title>
        <meta charset="UTF-8">
    </head>

    <body>
        <div class="container">
            <h1><?php echo $m["bienvenida"]; ?> </h1>

            <p>
                <?php echo $m["visitas"]; ?>
                <strong><?php echo $visitas; ?></strong>
                <?php echo $m["veces"]; ?> .
            </p>

            <!-- ELEMENTO CON EL COLOR ELEGIDO --> 
             <div class="color-elegido">
                <h2><?php echo $m["color"] ?></h2>
                <p>
                    <?php echo htmlspecialchars($color); ?> 
                </p>
            </div>
            <hr>

            <!-- FORMULARIO DE PREFERENCIAS --> 
             <h2>Personaliza tu página</h2>
             <form action="preferencias.php" method="POST">
                <label>Selecciona un color:</label>
                <br>
                <select name="color">
                    <option value="rojo" 
                        <?php if ($color === "rojo") echo "selected"; ?>>
                        Rojo
                    </option>

                    <option value="verde" 
                        <?php if ($color === "verde") echo "selected"; ?>>
                        Verde
                    </option>

                    <option value="azul" 
                        <?php if ($color === "azul") echo "selected"; ?>>
                        Azul
                    </option>

                    <option value="amarillo" 
                        <?php if ($color === "amarillo") echo "selected"; ?>>
                        Amarillo 
                    </option>
                </select>
                <br>

                <label>Selecciona un idioma:</label>
                <br>
                <select name="idioma">
                    <option value="es" 
                        <?php if ($color === "es") echo "selected"; ?>>
                        Español 
                    </option>

                    <option value="va" 
                        <?php if ($color === "va") echo "selected"; ?>>
                        Valencià
                    </option>

                    <option value="en " 
                        <?php if ($color === "en") echo "selected"; ?>>
                        English 
                    </option>
                </select>
                <br> 

                <button type="submit" name="guardar">
                    Guardar preferencias
                </button>
             </form>
             <hr> 

            <!-- MOSTRAR LAS COOKIES -->
            <h2><?php echo $m["preferencias"]; ?></h2>

            <table>
                <tr>
                    <th>Cookies</th>
                    <th>Valo</th>
                </tr>
                <tr>
                    <td>Color</td>
                    <td><?php echo htmlspecialchars($color); ?></td>
                </tr>
                 <tr>
                    <td>Idioma</td>
                    <td><?php echo htmlspecialchars($idioma); ?></td>
                </tr>
                 <tr>
                    <td>Visitas</td>
                    <td><?php echo $visitas; ?></td> 
                </tr>
            </table> 

            <br>
            <!--BORRAR LAS COOKIES-->
            <form action="preferencias.php" method="POST">
                <button type="submit" name="borrar">
                    <?php echo $m["borrar"] ?>
                </button>
            </form>

        </div>




        
        </form>
    </body>
</html>

