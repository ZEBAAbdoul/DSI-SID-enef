<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Enseignant;

class EnseignantPublicController extends Controller
{
    public function index()
    {
        $enseignants = Enseignant::public()
            ->with('user.personne')
            ->get();

        return view('enseignants.index', compact('enseignants'));
    }

   public function show(Enseignant $enseignant)
{
    abort_unless(
        Enseignant::public()->whereKey($enseignant->id)->exists(),
        404
    );

    $enseignant->load('user.personne');

    $autres = Enseignant::public()
        ->whereKeyNot($enseignant->id)
        ->with('user.personne')
        ->limit(3)
        ->get();

    return view('enseignants.show', compact('enseignant', 'autres'));
}
}