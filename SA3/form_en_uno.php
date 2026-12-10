<?php
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if ($_POST['usuario'] === "usuario" and $_POST["clave"] === "1234"){
        header("Location: SA3/form_en_dos.php");
    } else {
        echo "Usuario o clave incorrectos";
    }
}

<!DOCTYPE html>
<html>
    <head>
        <title>Formulario de login</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <?php if (isset($err)) { ?>
            echo "<p> Revise usuario y contraseña </p>";
        }?>
        <form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" required><br><br>
            id = "usuario" name = "usuario" type = "text">

            <label for="clave">Clave:</label>
            <input id = "clave" name = "clave" type = "password">

            <input type="submit">
        </form>