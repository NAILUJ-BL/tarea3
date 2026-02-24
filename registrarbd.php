<?php
$conexion = new mysqli("localhost","root","","proyecto");

$nombre = $_POST['nombre'];
$sueldo = $_POST['sueldo'];

if($nombre=="" || $sueldo==""){
    echo "Campos vacíos";
    exit();
}

$conexion->query("INSERT INTO empleados(nombre,sueldo) VALUES('$nombre','$sueldo')");

echo "ok";
?>