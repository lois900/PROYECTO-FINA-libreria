<?php
include("conexion.php");
$sql = "SELECT titulo, tipo, precio FROM titulos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="index.php">Librería Online</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
<li class="nav-item"><a class="nav-link" href="libros.php">Libros</a></li>
<li class="nav-item"><a class="nav-link" href="autores.php">Autores</a></li>
<li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
</ul>
</div>
</div>
</nav>

<div class="container mt-5">

<h2>Listado de Libros</h2>


<table class="table table-bordered table-striped">

<tr>
<th>Título</th>
<th>Tipo</th>
<th>Precio</th>
</tr>

<?php foreach($resultado as $fila){ ?>

<tr>
<td><?php echo $fila['titulo']; ?></td>
<td><?php echo $fila['tipo']; ?></td>
<td><?php echo $fila['precio']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>