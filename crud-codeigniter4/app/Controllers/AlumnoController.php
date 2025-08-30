<?php

namespace App\Controllers;

use App\Models\AlumnoModel;
use App\Models\CursoModel;
use App\Models\AlumnoCursoModel;

class AlumnoController extends BaseController
{
    protected $alumnoModel;
    protected $cursoModel;
    protected $alumnoCursoModel;

    public function __construct()
    {
        $this->alumnoModel = new AlumnoModel();
        $this->cursoModel = new CursoModel();
        $this->alumnoCursoModel = new AlumnoCursoModel();
    }

    public function index()
    {
        $alumnos = $this->alumnoModel->findAll();
        // Añadir conteo de asignaciones por alumno
        foreach ($alumnos as &$a) {
            $a['asign_count'] = $this->alumnoCursoModel->countByAlumno((int)$a['alumno']);
        }
        $data['alumnos'] = $alumnos;
        $data['cursos_exist'] = $this->cursoModel->countAllResults() > 0;
        return view('alumnos/index', $data);
    }

    public function create()
    {
        return view('alumnos/create');
    }

    public function store()
    {
        $datos = [
            'nombre'         => $this->request->getPost('nombre'),
            'apellido'       => $this->request->getPost('apellido'),
            'direccion'      => $this->request->getPost('direccion'),
            'movil'          => $this->request->getPost('movil'),
            'email'          => $this->request->getPost('email'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'user'           => 'admin', 
            'inactivo'       => 0,
        ];
        $this->alumnoModel->save($datos);

        return redirect()->to('/alumnos');
    }

    public function edit($id)
    {
        $data['alumno'] = $this->alumnoModel->find($id);
        return view('alumnos/edit', $data);
    }

    public function update($id)
    {
        $this->alumnoModel->update($id, [
            'nombre'    => $this->request->getPost('nombre'),
            'apellido'  => $this->request->getPost('apellido'),
            'direccion' => $this->request->getPost('direccion'),
            'movil'     => $this->request->getPost('movil'),
            'email'     => $this->request->getPost('email'),
            'user'      => 'admin', 
            'inactivo'  => $this->request->getPost('inactivo') ?? 0,
        ]);

        return redirect()->to('/alumnos');
    }

    public function delete($id)
    {
        $this->alumnoModel->delete($id);
        return redirect()->to('/alumnos');
    }

    // Devuelve JSON con todos los cursos y marca si están asignados al alumno
    public function getCursos($alumnoId)
    {
        $cursos = $this->cursoModel->findAll();
        $asignados = array_column($this->alumnoCursoModel->getAsignadosByAlumno((int)$alumnoId), 'curso_id');
        $result = [];
        foreach ($cursos as $c) {
            $c['assigned'] = in_array((int)$c['curso'], $asignados, true);
            $result[] = $c;
        }
        return $this->response->setJSON($result);
    }

    // Devuelve JSON con los cursos asignados al alumno
    public function getAsignados($alumnoId)
    {
        $asigs = $this->alumnoCursoModel->getAsignadosByAlumno((int)$alumnoId);
        $result = [];
        foreach ($asigs as $a) {
            $curso = $this->cursoModel->find($a['curso_id']);
            if ($curso) {
                $result[] = $curso;
            }
        }
        return $this->response->setJSON($result);
    }

    // Sincroniza asignaciones desde POST (alumno_id, cursos[])
    public function syncAsignaciones()
    {
        $alumnoId = (int)$this->request->getPost('alumno_id');
        $cursos = $this->request->getPost('cursos') ?? [];
        if (!is_array($cursos)) {
            // si viene como cadena separada por comas
            $cursos = array_filter(array_map('intval', explode(',', (string)$cursos)));
        }
        $this->alumnoCursoModel->syncAsignaciones($alumnoId, $cursos);
        return $this->response->setJSON(['success' => true]);
    }
}
