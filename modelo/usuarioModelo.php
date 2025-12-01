<?php
    class db {
        public $conexion;

        public function __construct()
        {
            $dsn="mysql:host=localhost;dbname=dbmvc";
            $usuario="root";
            $clave = "";
            $this->conexion = new PDO($dsn,$usuario,$clave);
        }

        public function leer_tabla($tabla) {
            $resultado= array();
            $contador = 0;

            $consulta = "Select * from $tabla";
            $query=$this->conexion->query($consulta);

            while ($registro = $query->fetch()) {
                $resultado[$contador]=$registro;
                $contador++;
            }
            // var_dump($resultado);
            return $resultado;

        }

    }


?>