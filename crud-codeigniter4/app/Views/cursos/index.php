<!DOCTYPE html>
<html>
<head>
    <title>Lista de Cursos</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body>
<nav>
    <div class="nav-wrapper">
        <a href="#" class="brand-logo">Gestión</a>
        <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li><a href="<?= site_url('alumnos') ?>">Alumnos</a></li>
            <li><a href="<?= site_url('cursos') ?>">Cursos</a></li>
        </ul>
    </div>
</nav>
<div class="container">
    <h4><?= $titulo ?></h4>
    <a class="btn waves-effect" href="<?= site_url('cursos/create') ?>">➕ Nuevo Curso</a>
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($cursos as $row): ?>
            <tr>
                <td><?= $row['curso'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['profesor'] ?></td>
                <td><?= $row['inactivo'] ? 'Sí' : 'No' ?></td>
                <td>
                    <a class="btn-small blue" href="<?= site_url('cursos/edit/' . $row['curso']) ?>">✏️ Editar</a>
                    <a class="btn-small red" href="<?= site_url('cursos/delete/' . $row['curso']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>