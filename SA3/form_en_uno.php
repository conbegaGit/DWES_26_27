<?php
// siva bien redirige a descuento_enunciado.php, si va mal mensaje de error
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if ($_POST['usuario'] === "usuario" and $_POST['clave'] === "1234"){
        header("Location:bienvenido.html");
        //header("Location:descuento_enunciado.php");
    } else{
        $err = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de login</title>
</head>
<body>
    <?php if(isset($err)){
        echo "Revise usuarioy contraseña";
    }?>
    <form action= "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method = "POST">
        <label for = "usuario">Usuario:</label>
            <input value="<?php if(isset($usuario))echo $usuario;?>" 
            id = "usuario" name="usuario" type="text">
            <br><br>

            <label for = "clave">Contraseña:</label>
            <input id = "clave " name="clave" type="password">
            <br><br>
            
            <input type="submit">
    </form>
</body>
</html>