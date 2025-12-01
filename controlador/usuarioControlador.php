<?php
    require_once("modelo/usuarioModelo.php");

    $db = new usuarioModelo;
    $usuarios = $db->leer_tabla("usuarios");

    require_once("vista/usuarioVista.php");


?>