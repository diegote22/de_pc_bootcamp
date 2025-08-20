<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Recibidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { margin-top: 50px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header text-white bg-success">
            <h2>¡Ficha Recibida Correctamente!</h2>
        </div>
        <div class="card-body">
            <h5 class="card-title">Resumen de los datos enviados:</h5>
            <?php
            // Verificamos si la solicitud fue hecha por el método POST
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                // 1. Recuperamos los datos de texto del formulario
                // usamos htmlspecialchars() por seguridad, para evitar inyección de código
                $fecha = htmlspecialchars($_POST['fecha']);
                $nombre = htmlspecialchars($_POST['nombre']);
                $edad = htmlspecialchars($_POST['edad']);
                $peliculas = htmlspecialchars($_POST['peliculas']);
                $apodo = htmlspecialchars($_POST['apodo']);

                // 2. Manejamos la imagen subida
                $mensaje_imagen = "";
                // Verificamos si se subió un archivo y no hubo errores
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                    $nombre_archivo = basename($_FILES["imagen"]["name"]);
                    $mensaje_imagen = "Se recibió la imagen: <strong>" . htmlspecialchars($nombre_archivo) . "</strong>";
                    // Aquí podrías mover el archivo a una carpeta permanente si quisieras guardarlo:
                    // $directorio_subida = 'uploads/';
                    // move_uploaded_file($_FILES['imagen']['tmp_name'], $directorio_subida . $nombre_archivo);
                } else {
                    $mensaje_imagen = "No se subió ninguna imagen.";
                }

                // 3. Mostramos los datos en pantalla
                echo "<p><strong>Fecha:</strong> " . $fecha . "</p>";
                echo "<p><strong>Nombre y Apellido:</strong> " . $nombre . "</p>";
                echo "<p><strong>Edad:</strong> " . $edad . "</p>";
                echo "<p><strong>Películas favoritas:</strong> " . $peliculas . "</p>";
                echo "<p><strong>Apodo:</strong> " . $apodo . "</p>";
                echo "<p><strong>Imagen:</strong> " . $mensaje_imagen . "</p>";

            } else {
                // Si alguien intenta acceder a este archivo directamente, mostramos un mensaje
                echo "<p class='alert alert-danger'>No se han recibido datos. Por favor, completa el formulario primero.</p>";
            }
            ?>
            <a href="index.php" class="btn btn-primary mt-3">Volver al formulario</a>
        </div>
    </div>
</div>

</body>
</html>