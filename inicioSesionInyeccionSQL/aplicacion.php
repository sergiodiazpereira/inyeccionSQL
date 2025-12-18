<?php
    foreach($datos as $usuario){
        echo "<p>Nombre: ".$usuario['nombreUsuario']."</p>
              <p>Contraseña: ".$usuario['contraseniaUsuario']."</p></br>";
    }
?>