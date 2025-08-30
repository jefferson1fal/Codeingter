<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Curso</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h4>Agregar Curso</h4>
    <form method="post" action="<?= site_url('cursos/store') ?>">
        <div class="input-field">
            <input type="text" id="nombre" name="nombre" required>
            <label for="nombre">Nombre del Curso</label>
        </div>
        <div class="input-field">
            <input type="text" id="profesor" name="profesor" required>
            <label for="profesor">Profesor</label>
        </div>
        <p>
            <label>
                <input type="checkbox" name="inactivo" value="1">
                <span>Inactivo</span>
            </label>
        </p>
        <button class="btn waves-effect" type="submit">Guardar</button>
        <a class="btn-flat" href="<?= site_url('cursos') ?>">⬅️ Volver</a>
    </form>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() { M.updateTextFields(); });
</script>
</body>
</html>