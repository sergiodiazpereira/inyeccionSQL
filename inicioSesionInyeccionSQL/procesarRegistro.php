<?php
/* SE REGISTRA UN USUARIO NUEVO */
    try{
        if ($_POST["contrasenia"] != $_POST["repetirContrasenia"]){
            throw new Exception("Has introducido dos contraseñas diferentes");
        }
        
        $direccion = "localhost";
        $usuario = "root";
        $contrasenia = "";
        $bd = "formularioiniciosesion";

        $conexion = new mysqli($direccion, $usuario, $contrasenia, $bd);

        $sql = "INSERT INTO usuarios(nombreUsuario, contraseniaUsuario) VALUES ('".$_POST['nombreUsuario']."', '".$_POST['contrasenia']."');";
        $resultado = $conexion->query($sql);
        if (!$resultado) {
            throw new Exception("No se ha podido registrar el usuario");
        }
        echo "<p>usuario registrado correctamente, <a href='index.html'>volver al inicio de sesion</a></p>";
    }catch (Exception $e){
        $mensaje = $e->getMessage();
        require "vistaError.php";
    }

?>