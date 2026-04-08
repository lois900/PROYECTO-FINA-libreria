<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Librería Online</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="styles.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="#">Librería Online</a>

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

<header class="py-5 bg-image-full" style="background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da'); background-size:cover;">
<div class="text-center my-5 text-white">
<h1 class="fw-bold">Bienvenido a la Librería Online 📚</h1>
<p>Consulta libros y autores disponibles</p>
</div>
</header>

<section class="py-5">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">

<h2>Sobre el proyecto</h2>

<p class="lead">
Este portal permite consultar libros disponibles y autores registrados.
</p>

<p>
Proyecto final usando HTML, CSS, JavaScript, PHP y MySQL.
</p>

</div>
</div>
</div>
</section>

<footer class="py-4 bg-dark text-white text-center">
Proyecto Final Librería 2026
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>