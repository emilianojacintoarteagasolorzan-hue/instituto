<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    // LISTAR ESTUDIANTES
    public function listarEstudiantes()
    {
        return response()->json(Estudiante::all(), 200);
    }

    // CREAR ESTUDIANTE
    public function crearEstudiante(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:estudiantes,correo'
        ]);

        $estudiante = Estudiante::create($datos);

        return response()->json([
            'mensaje' => 'Estudiante creado correctamente',
            'estudiante' => $estudiante
        ], 201);
    }

    // MOSTRAR ESTUDIANTE
    public function mostrarEstudiante(int $id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'mensaje' => 'Estudiante no encontrado'
            ], 404);
        }

        return response()->json($estudiante, 200);
    }

    // EDITAR ESTUDIANTE
    public function editarEstudiante(Request $request, int $id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'mensaje' => 'Estudiante no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'apellido' => 'sometimes|required|string|max:255',
            'correo' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('estudiantes', 'correo')->ignore($id)
            ]
        ]);

        $estudiante->update($datos);

        return response()->json([
            'mensaje' => 'Estudiante actualizado correctamente',
            'estudiante' => $estudiante
        ], 200);
    }

    // ELIMINAR ESTUDIANTE
    public function eliminarEstudiante(int $id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'mensaje' => 'Estudiante no encontrado'
            ], 404);
        }

        $estudiante->delete();

        return response()->json([
            'mensaje' => 'Estudiante eliminado correctamente'
        ], 200);
    }
}
