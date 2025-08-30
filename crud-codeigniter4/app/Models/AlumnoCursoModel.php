<?php

namespace App\Models;

use CodeIgniter\Model;

class AlumnoCursoModel extends Model
{
    protected $table = 'alumno_curso';
    protected $primaryKey = 'id';
    protected $allowedFields = ['alumno_id', 'curso_id', 'fecha_asignacion'];

    public function getAsignadosByAlumno(int $alumnoId)
    {
        return $this->where('alumno_id', $alumnoId)->findAll();
    }

    public function countByAlumno(int $alumnoId): int
    {
        return $this->where('alumno_id', $alumnoId)->countAllResults();
    }

    public function syncAsignaciones(int $alumnoId, array $cursoIds)
    {
        // Eliminar existentes
        $this->where('alumno_id', $alumnoId)->delete();

        // Insertar nuevos
        $data = [];
        foreach ($cursoIds as $cid) {
            $data[] = ['alumno_id' => $alumnoId, 'curso_id' => (int)$cid];
        }
        if (!empty($data)) {
            $this->insertBatch($data);
        }

        return true;
    }
}

