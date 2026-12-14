<?php
if(!isset($_GET["usuario"])|| !isset($_GET["clave"])){
        echo"Error: debes debes introducir usuario y contraseña";
        echo"<br/>";
    }
elseif(empty($_GET["usuario"])|| empty($_GET["clave"])){
        echo "Error: los campos son obligatorios";
        echo"<br/>";
    }
