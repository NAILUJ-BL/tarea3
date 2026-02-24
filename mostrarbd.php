<?php
$conexion = new mysqli("localhost","root","","proyecto");

$resultado = $conexion->query("SELECT * FROM empleados");

while($fila = $resultado->fetch_assoc()){
    echo "<tr>
            <td>{$fila['id']}</td>
            <td>{$fila['nombre']}</td>
            <td>{$fila['sueldo']}</td>
          </tr>";
}
?>