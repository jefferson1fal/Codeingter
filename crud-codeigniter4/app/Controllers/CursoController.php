<?php

namespace App\Controllers;

use App\Models\CursoModel;

class CursoController extends BaseController
{
    public function index()
    {
        $cursoModel = new CursoModel();
        $data['cursos'] = $cursoModel->findAll();
        $data['titulo'] = 'Cursos';
        return view('cursos/index', $data);
    }

    public function create()
    {
        return view('cursos/create');
    }

    public function store()
    {
        $cursoModel = new CursoModel();
        $cursoModel->save([
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor'),
            'inactivo' => $this->request->getPost('inactivo') ?? 0
        ]);
        return redirect()->to('/cursos');
    }

    public function edit($id)
    {
        $cursoModel = new CursoModel();
        $data['curso'] = $cursoModel->find($id);
        return view('cursos/edit', $data);
    }

    public function update($id)
    {
        $cursoModel = new CursoModel();
        $cursoModel->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor'),
            'inactivo' => $this->request->getPost('inactivo') ?? 0
        ]);
        return redirect()->to('/cursos');
    }

    public function delete($id)
    {
        $cursoModel = new CursoModel();
        $cursoModel->delete($id);
        return redirect()->to('/cursos');
    }
}