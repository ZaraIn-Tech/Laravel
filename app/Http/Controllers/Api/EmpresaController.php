<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index() {
        return response()->json(Empresa::all(), 200);
    }

    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'nacionalitat' => 'nullable|string'
        ]);

        $empresa = Empresa::create($request->all());
        return response()->json($empresa, 201);
    }

    public function show($id) {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return response()->json(['message' => 'Empresa no trobada'], 404);
        }

        return response()->json($empresa, 200);
    }

    public function update(Request $request, $id) {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return response()->json(['message' => 'Empresa no trobada'], 404);
        }

        $request->validate([
            'nom' => 'sometimes|required|string',
            'nacionalitat' => 'sometimes|string'
        ]);

        $empresa->update($request->all());

        return response()->json($empresa, 200);
    }

    public function destroy($id) {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return response()->json(['message' => 'Empresa no trobada'], 404);
        }

        $empresa->delete();

        return response()->json(['message' => 'Empresa eliminada'], 200);
    }
}
