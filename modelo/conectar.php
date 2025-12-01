<?php
    class Conectar {
        public static function conexion() {

            try {
                $dsn="mysql:host=localhost;dbname=dbmvc";
                $usuario="root";
                $clave = "";
            
                $conexion = new PDO($dsn,$usuario,$clave);
                $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                $conexion->exec ("SET CHARACTER SET utf8");
                return $conexion;

            } catch (Exception $e) {
                dir ("Error ".$e->getMessage()." en línea ".$e->getLine());
            }
        }
    }
?>