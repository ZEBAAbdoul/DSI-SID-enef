<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Filiere;
use App\Models\CategorieFormation;
use App\Models\TypePiece;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FormationController extends Controller
{
    /**
     * Liste des formations
     */
    public function index(Request $request): View
{
    $query = Formation::with([
            'filiere',
            'categorie',
            'createur',
            'typesPieces',   // colonne « Pièces » de la liste
        ])
        ->withCount('sessions'); // modals de suppression (évite une requête par formation)

    // Recherche
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('titre', 'LIKE', "%{$search}%")
                ->orWhere('resume', 'LIKE', "%{$search}%")
                ->orWhere('mots_cles', 'LIKE', "%{$search}%");
        });
    }

    // Filtre type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Filtre filière
    if ($request->filled('filiere_id')) {
        $query->where('filiere_id', $request->filiere_id);
    }

    // Filtre catégorie
    if ($request->filled('categorie_id')) {
        $query->where('categorie_id', $request->categorie_id);
    }

    // Filtre statut
    if ($request->filled('statut')) {
        $query->where('statut', $request->statut);
    }

    // Filtre pièces : formations sans aucune pièce configurée
    if ($request->input('pieces') === 'sans') {
        $query->doesntHave('typesPieces');
    }

    $query->latest();

    // Pagination : 10, 25, 50, 100 ou "tous"
    $perPage = $request->input('per_page', 10);

    if ($perPage === 'tous') {
        $total = (clone $query)->count();
        $formations = $query->paginate($total > 0 ? $total : 1);
    } else {
        $perPage = in_array((int) $perPage, [10, 25, 50, 100], true)
            ? (int) $perPage
            : 10;

        $formations = $query->paginate($perPage);
    }

    $formations->withQueryString();

    $filieres = Filiere::orderBy('nom')->get();
    $categories = CategorieFormation::orderBy('nom')->get();

    return view(
        'admin.formations.index',
        compact('formations', 'filieres', 'categories')
    );
}


    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $filieres = Filiere::orderBy('nom')->get();
        $categories = CategorieFormation::orderBy('nom')->get();
        $tousTypesPieces = TypePiece::actifs()->get();

        return view(
            'admin.formations.create',
            compact('filieres', 'categories', 'tousTypesPieces')
        );
    }


    /**
     * Enregistrer une nouvelle formation
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:academique,continue_programmee,continue_a_la_carte'],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
            'categorie_id' => ['required', 'exists:categories_formation,id'],
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['nullable', 'string'],
            'objectifs' => ['nullable', 'string'],
            'contenu_programme' => ['nullable', 'string'],
            'duree' => ['nullable', 'string', 'max:255'],
            'public_cible' => ['nullable', 'string'],
            'cout_indicatif' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'mots_cles' => ['nullable', 'string', 'max:1000'],
            'statut' => ['required', 'in:ouverte,cloturee,brouillon'],

            // Pièces justificatives à fournir pour cette formation
            'pieces' => ['nullable', 'array'],
            'pieces.*.mode' => ['nullable', 'in:obligatoire,facultatif'],
            'pieces.*.actif' => ['nullable', 'boolean'],
            'pieces.*.obligatoire' => ['nullable', 'boolean'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Enregistrement de l'image (public/formations/)
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('image')) {
            $destinationPath = public_path('formations');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);

            $validated['image_url'] = 'formations/' . $imageName;
        }

        // Champs qui ne vont pas dans la table formations
        $pieces = $validated['pieces'] ?? [];
        unset($validated['image'], $validated['pieces']);

        $validated['created_by'] = Auth::id();

        $formation = DB::transaction(function () use ($validated, $pieces) {
            $formation = Formation::create($validated);
            $this->syncTypesPieces($formation, $pieces);

            return $formation;
        });

        return redirect()
            ->route('admin.formations.index')
            ->with('success', "La formation « {$formation->titre} » a été créée avec succès.");
    }


    /**
     * Afficher une formation
     */
    public function show(Formation $formation): View
    {
        $formation->load([
            'filiere',
            'categorie',
            'createur',
            'sessions',
            'typesPieces',
        ]);

        return view('admin.formations.show', compact('formation'));
    }


    /**
     * Formulaire de modification
     */
    public function edit(Formation $formation): View
    {
        $formation->load('typesPieces');

        $filieres = Filiere::orderBy('nom')->get();
        $categories = CategorieFormation::orderBy('nom')->get();
        $tousTypesPieces = TypePiece::actifs()->get();

        return view(
            'admin.formations.edit',
            compact('formation', 'filieres', 'categories', 'tousTypesPieces')
        );
    }


    /**
     * Modifier une formation
     */
    public function update(Request $request, Formation $formation): RedirectResponse
    {
        // dd($request->input('pieces'), $request->route()->getActionName());

        $validated = $request->validate([
            'type' => ['nullable', 'in:academique,continue_programmee,continue_a_la_carte'],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
            'categorie_id' => ['required', 'exists:categories_formation,id'],
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['nullable', 'string'],
            'objectifs' => ['nullable', 'string'],
            'contenu_programme' => ['nullable', 'string'],
            'duree' => ['nullable', 'string', 'max:255'],
            'public_cible' => ['nullable', 'string'],
            'cout_indicatif' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'mots_cles' => ['nullable', 'string', 'max:1000'],
            'statut' => ['required', 'in:ouverte,cloturee,brouillon'],

            // Pièces justificatives à fournir pour cette formation
            'pieces' => ['nullable', 'array'],
            'pieces.*.mode' => ['nullable', 'in:obligatoire,facultatif'],
            'pieces.*.actif' => ['nullable', 'boolean'],
            'pieces.*.obligatoire' => ['nullable', 'boolean'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Nouvelle image
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('image')) {
            $destinationPath = public_path('formations');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Supprimer l'ancienne image
            if (!empty($formation->image_url)) {
                $oldImage = public_path($formation->image_url);

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);

            $validated['image_url'] = 'formations/' . $imageName;
        }

        // Champs qui ne vont pas dans la table formations
        $pieces = $validated['pieces'] ?? [];
        unset($validated['image'], $validated['pieces']);

        DB::transaction(function () use ($formation, $validated, $pieces) {
            $formation->update($validated);
            $this->syncTypesPieces($formation, $pieces);
        });

        return redirect()
            ->route('admin.formations.index')
            ->with('success', "La formation « {$formation->titre} » a été mise à jour avec succès.");
    }


    /**
     * Supprimer une formation
     */
    public function destroy(Formation $formation): RedirectResponse
    {
        // Vérifier les sessions
        if ($formation->sessions()->exists()) {
            return redirect()
                ->route('admin.formations.index')
                ->with(
                    'error',
                    'Cette formation ne peut pas être supprimée car elle possède déjà une ou plusieurs sessions.'
                );
        }

        // Supprimer l'image
        if (!empty($formation->image_url)) {
            $imagePath = public_path($formation->image_url);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $titre = $formation->titre;

        // Les rattachements de pièces sont supprimés en cascade (clé étrangère)
        $formation->delete();

        return redirect()
            ->route('admin.formations.index')
            ->with('success', "La formation « {$titre} » a été supprimée avec succès.");
    }


    /**
     * Changer le statut
     */
    public function changerStatut(Request $request, Formation $formation): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:ouverte,cloturee,brouillon'],
        ]);

        $formation->update(['statut' => $validated['statut']]);

        return back()->with('success', 'Le statut de la formation a été modifié avec succès.');
    }


    /**
     * Synchronise les pièces justificatives exigées pour une formation.
     *
     * @param array $pieces  Format : [type_piece_id => ['mode' => 'obligatoire'|'facultatif'|'']]
     */
    private function syncTypesPieces(Formation $formation, array $pieces): void
    {
        $types = TypePiece::actifs()->get()->keyBy('id');
        $sync = [];

        // 1. Pièces choisies dans le formulaire (types actifs uniquement)
        foreach ($pieces as $typeId => $data) {
            $mode = $data['mode'] ?? '';

            if ($mode === '' || ! $types->has($typeId)) {
                continue;
            }

            $sync[$typeId] = [
                'obligatoire' => $mode === 'obligatoire',
                'ordre'       => $types[$typeId]->ordre,
            ];
        }

        // 2. Conserver les rattachements vers des types désactivés (non affichés dans le formulaire)
        $conserves = DB::table('formation_type_piece')
            ->where('formation_id', $formation->id)
            ->whereNotIn('type_piece_id', $types->keys())
            ->get(['type_piece_id', 'obligatoire', 'ordre']);

        foreach ($conserves as $c) {
            $sync[$c->type_piece_id] = [
                'obligatoire' => (bool) $c->obligatoire,
                'ordre'       => $c->ordre,
            ];
        }

        // 3. Un seul sync, avec l'ensemble
        $formation->typesPieces()->sync($sync);
    }
}
