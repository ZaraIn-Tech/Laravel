<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Personatge;
use Illuminate\Http\Request;

class PersonatgeController extends Controller
{
    // GET all
    public function index(Request $request)
    {
        $query = Personatge::query();

        // Filter by species
        if ($request->filled('especie')) {
            $query->where(
                'especie',
                'like',
                '%' . $request->especie . '%'
            );
        }

        // Order alphabetically
        $query->orderBy('nom', 'asc');

        return response()->json(
            $query->get(),
            200
        );
    }

    // POST
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'especie' => 'required|string|max:255',
            'any_aparicio' => 'required|integer|min:1950'
        ]);

        $personatge = Personatge::create(
            $request->all()
        );

        return response()->json(
            $personatge,
            201
        );
    }

    // GET one
    public function show($id)
    {
        $personatge = Personatge::find($id);

        if (!$personatge) {
            return response()->json([
                'message' => 'Personatge no trobat'
            ], 404);
        }

        return response()->json(
            $personatge,
            200
        );
    }

    // PUT
    public function update(Request $request, $id)
    {
        $personatge = Personatge::find($id);

        if (!$personatge) {
            return response()->json([
                'message' => 'Personatge no trobat'
            ], 404);
        }

        $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'especie' => 'sometimes|required|string|max:255',
            'any_aparicio' => 'sometimes|required|integer|min:1950'
        ]);

        $personatge->update(
            $request->all()
        );

        return response()->json(
            $personatge,
            200
        );
    }

    // DELETE
    public function destroy($id)
    {
        $personatge = Personatge::find($id);

        if (!$personatge) {
            return response()->json([
                'message' => 'Personatge no trobat'
            ], 404);
        }

        $personatge->delete();

        return response()->json([
            'message' => 'Personatge eliminat'
        ], 200);
    }
}
