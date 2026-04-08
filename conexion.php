<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "dblibreria";

try{
    $conexion = new PDO("mysql:host=$servidor;dbname=$bd;charset=utf8",$usuario,$password);
}catch(PDOException $e){
    echo "Error de conexión: ".$e->getMessage();
}

?>