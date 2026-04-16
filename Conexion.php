<?php 
    class Conexion {
        public function conectar(){
            $servidor = "localhost";
            $usuario = "TU_USUARIO";
            $password = "TU_CONTRASEÑA";
            $db = "NOMBRE DE TU BD";
            $conexion = mysqli_connect($servidor, $usuario, $password, $db);
            return $conexion;
        }
    }
