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
            <?php echo $m["veces"]; ?>
        </p>
    <!--- ELEMENTO CON EL COLOR ELEGIDO --->
    <div class="color-elegido">
        <h2><?php echo $m["color"]; ?></h2>
        <p>
            <?php echo htmlspecialchars($color); ?>
        </p>
    </div>
    <hr>

    <!--- FORMULARIO DE PREFERENCIAS --->
    <h2>Personaliza tu pagina</h2>
    <form action="actividad2_preferencias.php" method="POST">
        <label>Selecciona un color:</label>
        <br>
        <select name="color">
            <option value="rojo"
            <?php if($color == "rojo") echo "selected"; ?>>Rojo
        </option>
        <option value="verde"
            <?php if($color == "verde") echo "selected"; ?>>Verde
        </option>
        <option value="azul"
            <?php if($color == "azul") echo "selected"; ?>>Azul
        </option>
        </select>

        <label>Selecciona un idioma:</label>
        <br>
        <select name="idioma">
            <option value="es"
            <?php if($idioma == "es") echo "selected"; ?>>Español
        </option>
        <option value="va"
            <?php if($idioma == "va") echo "selected"; ?>>Valenciano
        </option>
        <option value="en"
            <?php if($idioma == "en") echo "selected"; ?>>Ingles
        </option>
        </select>
        <br>
        <input type="submit" value="Guardar preferencias">
    </form>
    <hr>

    <!--- MOSTRAR LAS COOKIES --->
    <h2><?php echo $m["preferencias"]; ?></h2>

    <table>
        <tr>
            <th>Cookies</th>
            <th>Valor</th>
        </tr>
        <tr>
            <td>Color</td>
            <td><?php echo htmlspecialchars($color); ?></td>
        </tr>
        <tr>
            <td>Idioma</td>
            <td><?php echo htmlspecialchars($idioma); ?></td>
        </tr>
    </table>

    <br>
    <!--- BORRAR LAS COOKIES --->
    <form action="actividad2_preferencias.php" method="POST">
        <button type="submit" name="borrar">
            <?php echo $m["borrar"]; ?>
        </button>
    </form>
</body>
</html>