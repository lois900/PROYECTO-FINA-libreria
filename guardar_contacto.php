<?php

include("conexion.php"); 

$correo = $_POST['correo']; 
$nombre = $_POST['nombre'];
$asunto = $_POST['asunto'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO contacto(fecha, correo, nombre, asunto, comentario)
VALUES(NOW(), ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql); 
$stmt->execute([$correo,$nombre,$asunto,$comentario]); 

echo "Guardado correctamente"; // Mensaje de éxito

?>