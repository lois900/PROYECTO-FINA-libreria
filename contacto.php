<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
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

<form action="guardar_contacto.php" method="POST" class="container mt-5">

<input class="form-control mb-3" type="email" name="correo" placeholder="Correo">

<input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre"> 

<input class="form-control mb-3" type="text" name="asunto" placeholder="Asunto">

<textarea class="form-control mb-3" name="comentario"></textarea>

<button class="btn btn-primary">Enviar</button>

</form>