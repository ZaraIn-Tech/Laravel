<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plataforma;
use Illuminate\Http\Request;

class PlataformaController extends Controller
{
    public function index() {
        return response()->json(Plataforma::all(), 200);
    }

    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|string|unique:plataformes,nom'
        ]);

        $plataforma = Plataforma::create($request->all());

        return response()->json($plataforma, 201);
    }

    public function destroy($id) {
        $plataforma = Plataforma::find($id);

        if (!$plataforma) {
            return response()->json(['message' => 'Plataforma no trobada'], 404);
        }

        $plataforma->delete();

        return response()->json(['message' => 'Plataforma eliminada'], 200);
    }
}
