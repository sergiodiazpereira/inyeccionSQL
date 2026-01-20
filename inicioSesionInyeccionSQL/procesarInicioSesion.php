<?php
/* NO SE HA HECHO CON MVC POR PETICIÓN DE LA PROFESORA (SON POCOS PROCESOS) */

    try{
        // Asignamos las credenciales para entrar a la base de datos
        $direccion = "localhost";
        $usuario = "root";
        $contrasenia = "";
        $bd = "formularioiniciosesion";

        // Conectamos
        $conexion = new mysqli($direccion, $usuario, $contrasenia, $bd);

        // Si el usuario ha marcado iniciar sesión con prepare, se ejecuta la consulta como tal
        if(isset($_POST["prepare"])){
            $sql = "SELECT * FROM usuarios WHERE nombreUsuario = ? AND contraseniaUsuario = ?;";
            $stmt = $conexion->prepare($sql); // Preparamos el sql que vamos a ejecutar y le enviamos la "plantilla" al motor
            $stmt->bind_param("ss", $_POST['nombreUsuario'], $_POST['contrasenia']); // Le asignamos valor a la variable de la plantilla
            $stmt->execute(); // Ejecutamos
            $resultado = $stmt->get_result(); // Recogemos resultado
        }else{
            $sql = "SELECT * FROM usuarios WHERE nombreUsuario = '".$_POST['nombreUsuario']."' AND contraseniaUsuario = '".$_POST['contrasenia']."' ;";
            $resultado = $conexion->query($sql); // Ejecutamos la consulta tal y como la hemos formado con concatenación
        }    

        // Si el numero de filas devuelto es menor que 0, significará que no existe ningun usuario y contraseña con las credenciales introducidas
        if ($resultado->num_rows > 0) {

            session_start();
            $_SESSION['usuario'] = $_POST["nombreUsuario"];
            
            $sql = "SELECT * FROM usuarios;";
            $resultado = $conexion->query($sql);
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
            require "aplicacion.php"; // Muestra la vista con los datos necesarios
        } else {
            throw new Exception("Usuario o contraseña incorrectos");
        }
    }catch (Exception $e){
        $mensaje = $e->getMessage();
        require "vistaError.php";
    }

?>