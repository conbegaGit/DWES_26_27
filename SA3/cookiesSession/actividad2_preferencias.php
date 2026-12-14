<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <div class="contenedor">
            <h1><?php echo $m["bienvenida"]; ?></h1>
            
            <p>
                <?php echo $m["visitas"]; ?>
                <strong><?php echo $visitas; ?></strong>
                <?php echo $m["veces"] ?>.
            </p>

            <div class="color-elegido">
                <h2><?php echo $m["color"]; ?></h2>
                <p>
                    <?php echo htmlspecialchars($color); ?>
                </p>
            </div>
            <hr>

            <!-- FORMULARIO DE PREFERENCIAS -->
            <h2>Personaliza tu pagina</h2>
            <form action="actividad2_preferencias.php" method="POST">
                <label>Selecciona un color:</label>
                <br>
                <select name="color">
                    <option value="rojo">
                        <?php if ($color == "rojo") echo "selected";?>
                        Rojo
                    </option>
                    <option value="verde">
                        <?php if ($color == "verde") echo "selected";?>
                        Verde
                    </option>
                    <option value="azul">
                        <?php if ($color == "azul") echo "selected";?>
                        Azul
                    </option>
                    <option value="amarillo">
                        <?php if ($color == "amarillo") echo "selected";?>
                        Amarillo
                    </option>
                </select>

                <br>

                <label>Selecciona un idioma:</label>
                    <option value="es">
                        <?php if ($color == "es") echo "selected";?>
                        Español
                    </option>
                    <option value="val">
                        <?php if ($color == "val") echo "selected";?>
                        Valencià
                    </option>
                    <option value="en">
                        <?php if ($color == "en") echo "selected";?>
                        English
                    </option>

                    <br>

                    <button type="submit" name="guardar">
                        Guardar preferencias
                    </button>
            </form>

            <hr>

            <!-- Mostrar las cookies -->
            <h2><?php echo $m["preferencias"]; ?></h2>

            <table>
                <tr>
                    <th>Cookie</th>
                    <th>Valor</th>
                </tr>
                <tr>
                    <td>color</td>
                    <td><?php echo htmlspecialchars($color);?></td>
                </tr>
                <tr>
                    <td>idioma</td>
                    <td><?php echo htmlspecialchars($idioma);?></td>
                </tr>
                <tr>
                    <td>visitas</td>
                    <td><?php echo $visitas; ?></td>
                </tr>
            </table>

            <br>

            <!-- Borrar las Cookies -->
             <form action = "actividad2_preferencias.php" method="POST">
                <button type="submit" name="borrar">
                    <?php echo $m["borrar"]; ?>
                </button>
             </form>
        </div>        
    </body>
</html>