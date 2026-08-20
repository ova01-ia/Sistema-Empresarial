<?php
    $conexion = new mysqli("localhost", "empresa_user", "Empresa123!", "mi_empresa");
    if ($conexion->connect_error) {
        die("Conexion pailas: " . $conexion->connect_error);
    }
?>
