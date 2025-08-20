<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-T">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container mt-5">
    <div class="ficha-personal-card">
        <h1 class="text-center mb-4">Ficha Personal</h1>

        <form action="procesar.php" method="post" enctype="multipart/form-data">

            <div class="text-center mb-4">
                <img id="preview" src="https://via.placeholder.com/150" alt="Imagen de perfil" class="img-preview">
                <div class="mt-2">
                    <label for="imagen" class="form-label">Subir una imagen</label>
                    <input class="form-control" type="file" id="imagen" name="imagen" accept="image/*">
                </div>
            </div>

            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha:</label>
                <input type="date" class="form-control" id="fecha" name="fecha" required>
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre y Apellido:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Juan Pérez" required>
            </div>

            <div class="mb-3">
                <label for="edad" class="form-label">Edad:</label>
                <input type="number" class="form-control" id="edad" name="edad" placeholder="Ej: 25" required>
            </div>

            <div class="mb-3">
                <label for="peliculas" class="form-label">Películas favoritas:</label>
                <input type="text" class="form-control" id="peliculas" name="peliculas" placeholder="Ej: Star Wars, El Padrino">
            </div>

            <div class="mb-3">
                <label for="apodo" class="form-label">Apodo:</label>
                <input type="text" class="form-control" id="apodo" name="apodo" placeholder="Ej: Juancho">
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Enviar Ficha</button>
            </div>

        </form>
    </div>
</div>

<script>
    // Seleccionamos el input de la imagen y el tag <img> donde se mostrará
    const inputImagen = document.getElementById('imagen');
    const previewImg = document.getElementById('preview');

    // Escuchamos el evento 'change' del input
    inputImagen.addEventListener('change', function(event) {
        // Obtenemos el archivo seleccionado
        const file = event.target.files[0];
        if (file) {
            // Creamos una URL para el archivo y la asignamos al 'src' de la imagen
            previewImg.src = URL.createObjectURL(file);
        }
    });
</script>

</body>
</html>