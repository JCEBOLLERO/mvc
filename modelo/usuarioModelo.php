<?php
    class usuarioModelo {

        private $db;
        private $resultado;

        public function __construct()
        {
            require_once("modelo/conectar.php");
            $this->db=Conectar::conexion();
            $this->resultado = array();

        }

        public function leer_tabla($tabla) {
            $consulta = "Select * from $tabla";
            $query=$this->db->query($consulta);

            while ($registro = $query->fetch(PDO::FETCH_ASSOC)) {
                $this->resultado[] = $registro;
            }
            // var_dump($resultado);
            return $this->resultado;
        }
    }
?>