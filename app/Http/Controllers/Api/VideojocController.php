<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Videojoc;
use Illuminate\Http\Request;

class VideojocController extends Controller
{
    // GET /videojocs

    public function index(Request $request)
    {
        // Start query with relationships
        $query = Videojoc::with([
            'empresa',
            'plataformes'
        ]);

        // FILTER BY TITLE
        // Example:
        // /api/videojocs?titol=zelda
        if ($request->filled('titol')) {
            $query->where(
                'titol',
                'like',
                '%' . $request->titol . '%'
            );
        }

        // FILTER BY YEAR
        // Example:
        // /api/videojocs?min_any=2015
        if ($request->filled('min_any')) {
            $query->where(
                'any',
                '>=',
                $request->min_any
            );
        }

        // FILTER BY EMPRESA
        // Example:
        // /api/videojocs?empresa_id=1
        if ($request->filled('empresa_id')) {
            $query->where(
                'empresa_id',
                $request->empresa_id
            );
        }

        // FIELD SELECTION
        // Example:
        // /api/videojocs?camps=titol,any
        if ($request->filled('camps')) {

            $camps = explode(',', $request->camps);

            $query->select($camps);
        }

        // SORTING
        // Example:
        // /api/videojocs?ordenar_per=any&ordre=desc
        $sortField = $request->get('ordenar_per', 'id');

        $sortOrder = $request->get('ordre', 'asc');

        $query->orderBy($sortField, $sortOrder);

        return response()->json(
            $query->get(),
            200
        );
    }

    // POST /videojocs
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'titol' => 'required|string|max:255',
            'genere' => 'required|string|max:255',
            'any' => 'required|integer|min:1950'
        ]);

        // Create
        $videojoc = Videojoc::create($request->all());

        return response()->json($videojoc, 201);
    }

    // GET /videojocs/{id}
    public function show($id)
    {
        $videojoc = Videojoc::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        return response()->json(
            $videojoc->load(['empresa', 'plataformes']),
            200
        );
    }


    // PUT /videojocs/{id}
    public function update(Request $request, $id)
    {
        // Find
        $videojoc = Videojoc::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        // Validation
        $request->validate([
            'titol' => 'sometimes|required|string|max:255',
            'genere' => 'sometimes|required|string|max:255',
            'any' => 'sometimes|required|integer|min:1950'
        ]);

        // Update
        $videojoc->update($request->all());

        return response()->json($videojoc, 200);
    }

    // DELETE /videojocs/{id}
    public function destroy($id)
    {
        $videojoc = Videojoc::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        $videojoc->delete();

        return response()->json(['message' => 'Videojoc eliminat'], 200);
    }

    // PATCH /videojocs/{id}/assignar-empresa
    public function assignarEmpresa(Request $request, $id)
    {
        $videojoc = Videojoc::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        // Validate empresa exists
        $request->validate([
            'empresa_id' => 'required|exists:empreses,id'
        ]);

        // Assign
        $videojoc->empresa_id = $request->empresa_id;
        $videojoc->save();

        return response()->json([
            'message' => 'Empresa assignada correctament',
            'videojoc' => $videojoc->load('empresa')
        ], 200);
    }

    public function assignarPlataformes(Request $request, $id)
    {
        $videojoc = Videojoc::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        $request->validate([
            'plataformes' => 'required|array',
            'plataformes.*' => 'exists:plataformes,id'
        ]);

        // sync replaces old relations
        $videojoc->plataformes()->sync($request->plataformes);

        return response()->json([
            'message' => 'Plataformes actualitzades',
            'videojoc' => $videojoc->load(['empresa', 'plataformes'])
        ], 200);
    }

    public function recents()
    {
        $videojocs = Videojoc::orderBy(
            'created_at',
            'desc'
        )
            ->take(5)
            ->get();

        return response()->json(
            $videojocs,
            200
        );
    }

    public function videojocsAmbEmpresa()
    {
        $videojocs = Videojoc::join(
            'empreses',
            'videojocs.empresa_id',
            '=',
            'empreses.id'
        )
            ->select(
                'videojocs.id',
                'videojocs.titol',
                'videojocs.any',
                'empreses.nom as empresa_nom'
            )
            ->get();

        return response()->json(
            $videojocs,
            200
        );
    }
}

