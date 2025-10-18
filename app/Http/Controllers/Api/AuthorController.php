<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * Listar todos los autores
     */
    public function index()
    {
        // Si quieres paginar: Author::paginate(10);
        $authors = Author::orderBy('name', 'asc')->get();
        return response()->json($authors);
    }

    /**
     * Crear un nuevo autor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author = Author::create($validated);

        return response()->json([
            'message' => 'Autor creado exitosamente',
            'data' => $author
        ], 201);
    }

    /**
     * Mostrar un autor específico
     */
    public function show(string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        return response()->json($author);
    }

    /**
     * Actualizar un autor existente
     */
    public function update(Request $request, string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author->update($validated);

        return response()->json([
            'message' => 'Autor actualizado correctamente',
            'data' => $author
        ]);
    }

    /**
     * Eliminar un autor
     */
    public function destroy(string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        // Si tiene libros asociados, podrías prevenir la eliminación:
        if ($author->books()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar el autor porque tiene libros asociados'
            ], 409);
        }

        $author->delete();

        return response()->json(['message' => 'Autor eliminado correctamente']);
    }
}
