<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HolaController extends Controller
{
	public function saludar()
	{
    	$nom = "Alumne de DAW"; // o el teu nom
    	// Cridem a una vista i li passem dades
    	return view('salutacio', ['usuari' => $nom]);
	}
}

