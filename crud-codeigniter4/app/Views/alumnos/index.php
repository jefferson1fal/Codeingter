<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
    <h4>Alumnos</h4>
    <a class="btn waves-effect" href="<?= site_url('alumnos/create') ?>">➕ Nuevo Alumno</a>
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Dirección</th>
            <th>Móvil</th>
            <th>Email</th>
            <th>Cursos</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alumnos as $alumno): ?>
        <tr data-alumno-id="<?= $alumno['alumno'] ?>">
            <td class="alumno-id"><?= $alumno['alumno'] ?></td>
            <td><?= esc($alumno['nombre']) ?></td>
            <td><?= esc($alumno['apellido']) ?></td>
            <td><?= esc($alumno['direccion']) ?></td>
            <td><?= esc($alumno['movil']) ?></td>
            <td><?= esc($alumno['email']) ?></td>
            <td>
                <?php if (!empty($cursos_exist)): ?>
                    <i class="material-icons assign-icon" data-id="<?= $alumno['alumno'] ?>" style="cursor:pointer;color:<?= $alumno['asign_count'] ? 'green' : 'gray' ?>">assignment</i>
                    <i class="material-icons view-icon" data-id="<?= $alumno['alumno'] ?>" style="cursor:pointer; margin-left:8px;">visibility</i>
                    <span class="asign-count" style="margin-left:6px;"><?= $alumno['asign_count'] ?></span>
                <?php else: ?>
                    <small>No hay cursos</small>
                <?php endif; ?>
            </td>
            <td><?= $alumno['inactivo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a class="btn-small blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>">✏️ Editar</a>
                <a class="btn-small red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <!-- Modal asignar cursos -->
    <div id="modal-assign" class="modal">
      <div class="modal-content">
        <h5>Asignar Cursos</h5>
        <div id="assign-body">Cargando...</div>
      </div>
      <div class="modal-footer">
        <a href="#!" id="save-assign" class="modal-close waves-effect waves-green btn">Guardar</a>
        <a href="#!" class="modal-close waves-effect btn-flat">Cancelar</a>
      </div>
    </div>

    <!-- Modal ver asignados -->
    <div id="modal-view" class="modal">
      <div class="modal-content">
        <h5>Cursos Asignados</h5>
        <div id="view-body">Cargando...</div>
      </div>
      <div class="modal-footer">
        <a href="#!" class="modal-close waves-effect btn-flat">Cerrar</a>
      </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.modal');
        M.Modal.init(elems);

        const getCursosUrl = '<?= site_url('alumnos/get-cursos') ?>';
        const getAsignadosUrl = '<?= site_url('alumnos/get-asignados') ?>';
        const syncUrl = '<?= site_url('alumnos/sync-asignaciones') ?>';

        let currentAlumno = null;
        let assignModal = M.Modal.getInstance(document.getElementById('modal-assign'));
        let viewModal = M.Modal.getInstance(document.getElementById('modal-view'));

        // Abrir modal de asignación
        document.querySelectorAll('.assign-icon').forEach(function(el){
            el.addEventListener('click', function(){
                const id = this.getAttribute('data-id');
                currentAlumno = id;
                document.getElementById('assign-body').innerHTML = 'Cargando...';
                fetch(getCursosUrl + '/' + id)
                    .then(r => r.json())
                    .then(list => {
                        if (!Array.isArray(list)) list = [];
                        const html = list.map(c => `\n                            <p>\n                                <label>\n                                    <input type="checkbox" class="curso-checkbox" value="${c.curso}" ${c.assigned ? 'checked' : ''}/>\n                                    <span>${c.nombre} (${c.profesor})</span>\n                                </label>\n                            </p>`).join('');
                        document.getElementById('assign-body').innerHTML = `<form id="assign-form">${html}</form>`;
                        assignModal.open();
                    })
                    .catch(()=>{ document.getElementById('assign-body').innerHTML = '<p class="red-text">Error al cargar cursos</p>'; assignModal.open(); });
            });
        });

        // Guardar asignaciones
        document.getElementById('save-assign').addEventListener('click', function(e){
            if (!currentAlumno) return;
            const checked = Array.from(document.querySelectorAll('#assign-form .curso-checkbox:checked')).map(i=>i.value);
            const formData = new FormData();
            formData.append('alumno_id', currentAlumno);
            checked.forEach(c => formData.append('cursos[]', c));

            fetch(syncUrl, { method: 'POST', body: formData })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        // actualizar contador y color en la fila
                        const row = document.querySelector('tr[data-alumno-id="' + currentAlumno + '"]');
                        if (row) {
                            const countEl = row.querySelector('.asign-count');
                            const iconEl = row.querySelector('.assign-icon');
                            const newCount = checked.length;
                            if (countEl) countEl.textContent = newCount;
                            if (iconEl) iconEl.style.color = newCount > 0 ? 'green' : 'gray';
                        }
                        M.toast({html: 'Asignaciones actualizadas'});
                    } else {
                        M.toast({html: 'Error al actualizar'});
                    }
                })
                .catch(()=> M.toast({html: 'Error de red'}));
        });

        // Ver asignados
        document.querySelectorAll('.view-icon').forEach(function(el){
            el.addEventListener('click', function(){
                const id = this.getAttribute('data-id');
                document.getElementById('view-body').innerHTML = 'Cargando...';
                fetch(getAsignadosUrl + '/' + id)
                    .then(r => r.json())
                    .then(list => {
                        if (!Array.isArray(list) || list.length === 0) {
                            document.getElementById('view-body').innerHTML = '<p>Sin cursos asignados</p>';
                        } else {
                            const html = '<ul class="collection">' + list.map(c => `<li class="collection-item">${c.nombre} (${c.profesor})</li>`).join('') + '</ul>';
                            document.getElementById('view-body').innerHTML = html;
                        }
                        viewModal.open();
                    })
                    .catch(()=>{ document.getElementById('view-body').innerHTML = '<p class="red-text">Error al cargar</p>'; viewModal.open(); });
            });
        });

      });
    </script>
</body>
</html>
