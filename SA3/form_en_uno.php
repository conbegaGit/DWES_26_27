<?php
    // si va bien redirige al principal.php si vamal mensaje de error
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if($_POST['usuario'] == "usuario" and $_POST["clave"]=="1234"){
            header("Location: login_procesar.php");
        }else{
            $err = true;
        }
    }
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formulario de login</title>
    </head>
    <body>
        <?php if(isset($err)){
            echo "<p>revise usuario y contaseña</p>";
        }?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?> " method="POST">

            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" >
            <br><br>

            <label for="clave">Contraseña:</label>
            <input type="password" name="clave" id="clave">
            <br><br>

            <label for="correo">Correo electrónico:</label>
            <input type="email" name="correo" id="correo" >
            <br><br>

            <input type="submit">

        </form>
    </body>
    </html>