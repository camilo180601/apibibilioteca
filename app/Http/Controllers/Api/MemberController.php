<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Member;

class MemberController extends Controller
{
    /**
     * Listado (con paginación y búsqueda opcional).
     * GET /api/members?per_page=10&q=texto
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $search  = $request->input('q');

        $query = Member::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('document', 'like', "%{$search}%");
            });
        }

        $members = $query->latest()->paginate($perPage);

        // Devuelve estructura { data: [...], links: {...}, meta: {...} }
        return response()->json($members);
    }

    /**
     * Crear miembro.
     * POST /api/members
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:members,email'],
            'document'  => ['nullable', 'string', 'max:50', 'unique:members,document'],
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Miembro creado exitosamente',
            'data'    => $member,
        ], 201);
    }

    /**
     * Ver detalle de un miembro.
     * GET /api/members/{id}
     */
    public function show(string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Miembro no encontrado'], 404);
        }

        return response()->json($member);
    }

    /**
     * Actualizar miembro.
     * PUT /api/members/{id}
     */
    public function update(Request $request, string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Miembro no encontrado'], 404);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => [
                'required', 'email', 'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'document'  => [
                'nullable', 'string', 'max:50',
                Rule::unique('members', 'document')->ignore($member->id),
            ],
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Miembro actualizado correctamente',
            'data'    => $member,
        ]);
    }

    /**
     * Eliminar miembro.
     * DELETE /api/members/{id}
     */
    public function destroy(string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Miembro no encontrado'], 404);
        }

        // Evitar borrar si tiene préstamos asociados
        if ($member->loans()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el miembro tiene préstamos asociados.',
            ], 409);
        }

        $member->delete();

        return response()->json(['message' => 'Miembro eliminado correctamente']);
    }
}
