<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="contenedor">
        </h1><?php echo $m["bienvenida"]; ?></h1>
        <p>
            <?php echo $m["visitas"]; ?>
            <strong><?php echo $visitas; ?></strong>
            <?php echo $m["veces"]; ?>
        </p>

        <!--Elemento con color elegido por el usuario-->
        <div class="color-elegido">
            <h2><?php echo $m["color"]; ?></h2>
            <p> <?php echo htmlspecialchars($color); ?></p>
        </div>
        <hr>

        <!--Formulario de preferencias-->
        <h2>Personalizar tu página</h2>
        <form action="actividad2_preferencias.php" method="post">
            <label for="color">selecionar un color</label>
            <br>
            <select name="color" id="color">
                <option value="rojo">
                    <?php if ($color == "rojo") echo "selected"; ?>
                    rojo
                </option>
                <option value="verde">
                    <?php if ($color == "verde") echo "selected"; ?>
                    verde
                </option>
                <option value="azul">
                    <?php if ($color == "azul") echo "selected"; ?>
                    azul
                </option>
                <option value="amarillo">
                    <?php if ($color == "amarillo") echo "selected"; ?>
                    amarillo
                </option>
            </select>
            <select name="idioma" id="">
                <option value="castellano">
                    <?php if ($idioma == "castellano") echo "selected"; ?>
                    castellano
                </option>
                <option value="en">
                    <?php if ($idioma == "en") echo "selected"; ?>
                    ingles
                </option>
                <option value="valenciano">
                    <?php if ($idioma == "valenciano") echo "selected"; ?>
                    valenciano
                </option>
            </select>
            <br>
            <button type="submit" name="guardar">
                guardar preferencias
            </button>
        </form>
        <hr>
        <!-- Mostrar las cookies -->
        <h2><?php echo $m["preferencias"]; ?></h2>

        <table>
            <tr>
                <th>Cookies</th>
                <th>Valor</th>
            </tr>
            <tr></tr>
                <td>color</td>
                <td><?php echo htmlspecialchars($color); ?></td>
            </tr>
            <tr>
                <td>idioma</td>
                <td><?php echo htmlspecialchars($idioma); ?></td>
            </tr>
            <tr>
                <td>Visitas</td>
                <td><?php echo $visitas; ?></td>
            </tr>
        </table>

        <br>
        <!-- Borrar cookies -->
        <form action="actividad2_preferencias.php" method="post">
            <button type="submit" name="borrar">
                <?php echo $m["borrar"]; ?>
            </button>
        </form>
    </div>
</body>
</html>