<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matricula;

class MatriculaController extends Controller
{
    // LISTAR MATRICULAS
    public function listarMatriculas()
    {
        $matriculas = Matricula::with('estudiante')->get();

        return response()->json($matriculas, 200);
    }

    // CREAR MATRICULA
    public function crearMatricula(Request $request)
    {
        $datos = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'curso' => 'required|string|max:255',
            'fecha_matricula' => 'required|date_format:Y-m-d'
        ]);

        $matricula = Matricula::create($datos);

        return response()->json([
            'mensaje' => 'Matricula creada correctamente',
            'matricula' => $matricula->load('estudiante')
        ], 201);
    }

    // MOSTRAR MATRICULA
    public function mostrarMatricula( int $id)
    {
        $matricula = Matricula::with('estudiante')->find($id);

        if (!$matricula) {
            return response()->json([
                'mensaje' => 'Matricula no encontrada'
            ], 404);
        }

        return response()->json($matricula, 200);
    }

    // EDITAR MATRICULA
    public function editarMatricula(Request $request, int $id)
    {
        $matricula = Matricula::find($id);

        if (!$matricula) {
            return response()->json([
                'mensaje' => 'Matricula no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'estudiante_id' => 'sometimes|required|exists:estudiantes,id',
            'curso' => 'sometimes|required|string|max:255',
            'fecha_matricula' => 'sometimes|required|date_format:Y-m-d'
        ]);

        $matricula->update($datos);

        return response()->json([
            'mensaje' => 'Matricula actualizada correctamente',
            'matricula' => $matricula->load('estudiante')
        ], 200);
    }

    // ELIMINAR MATRICULA
    public function eliminarMatricula(int $id)
    {
        $matricula = Matricula::find($id);

        if (!$matricula) {
            return response()->json([
                'mensaje' => 'Matricula no encontrada'
            ], 404);
        }

        $matricula->delete();

        return response()->json([
            'mensaje' => 'Matricula eliminada correctamente'
        ], 200);
    }
}