<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Personne;
use App\Models\User;
use App\Notifications\CompteCreeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnseignantController extends Controller
{
    private const MOT_DE_PASSE_PAR_DEFAUT = 'enef@enef2026';
    private const ROLE = 'enseignant';
    private const DOSSIER_PHOTOS = 'enseignants/photos'; // dans public/

    public function index(Request $request): View
    {
        $query = Enseignant::with('user.personne')->reels();

        if ($request->filled('search')) {
            $query->recherche(trim($request->search));
        }

        if ($request->filled('statut')) {
            $query->byStatut($request->statut);
        }

        $enseignants = $query->latest()->paginate(10)->withQueryString();

        return view('admin.enseignants.index', compact('enseignants'));
    }

    public function create(): View
    {
        return view('admin.enseignants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->reglesPersonneEtUser()
                + $this->reglesEnseignant()
                + $this->reglesProfilPublic()
        );

        if ($erreur = $this->verifierConsentement($request, null)) {
            return back()->withInput()->withErrors(['photo_publique' => $erreur]);
        }

        $fichiers = $this->enregistrerFichiers($request);

        $user = DB::transaction(function () use ($validated, $request, $fichiers) {

            $personne = Personne::create($this->donneesPersonne($validated));

            $user = User::create([
                'personne_id'       => $personne->id,
                'email'             => $validated['email'],
                'password'          => Hash::make(self::MOT_DE_PASSE_PAR_DEFAUT),
                // Compte créé par un administrateur : adresse considérée comme vérifiée
                'email_verified_at' => now(),
            ]);

            $user->assignRole(self::ROLE);

            Enseignant::create([
                'user_id'    => $user->id,
                'specialite' => $validated['specialite'] ?? null,
                'telephone'  => $validated['telephone'] ?? $validated['telephone_personne'],
                'statut'     => $validated['statut'],
            ] + $this->donneesProfilPublic($request, $validated) + $fichiers);

            return $user;
        });

        // Envoi des identifiants hors transaction : un e-mail qui échoue n'annule pas la création.
        try {
            $user->notify(new CompteCreeNotification(self::MOT_DE_PASSE_PAR_DEFAUT));
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.enseignants.index')
                ->with(
                    'warning',
                    "Enseignant créé, mais l'e-mail n'a pas pu être envoyé à {$user->email}. "
                        . 'Mot de passe par défaut à lui transmettre : ' . self::MOT_DE_PASSE_PAR_DEFAUT
                );
        }

        return redirect()
            ->route('admin.enseignants.index')
            ->with('success', "L'enseignant a été créé. Ses identifiants ont été envoyés à {$user->email}.");
    }

    public function show(Enseignant $enseignant): View
    {
        $enseignant->load('user.personne');

        return view('admin.enseignants.show', compact('enseignant'));
    }

    public function edit(Enseignant $enseignant): View
    {
        $enseignant->load('user.personne');

        return view('admin.enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, Enseignant $enseignant): RedirectResponse
    {
        $enseignant->loadMissing('user.personne');

        $validated = $request->validate(
            $this->reglesPersonneEtUser($enseignant)
                + $this->reglesEnseignant()
                + $this->reglesProfilPublic()
        );

        if ($erreur = $this->verifierConsentement($request, $enseignant)) {
            return back()->withInput()->withErrors(['photo_publique' => $erreur]);
        }

        $fichiers = $this->enregistrerFichiers($request, $enseignant);

        DB::transaction(function () use ($validated, $request, $enseignant, $fichiers) {

            $enseignant->personne->update($this->donneesPersonne($validated));

            $enseignant->user->update(['email' => $validated['email']]);

            if (! $enseignant->user->hasRole(self::ROLE)) {
                $enseignant->user->syncRoles([self::ROLE]);
            }

            $enseignant->update([
                'specialite' => $validated['specialite'] ?? null,
                'telephone'  => $validated['telephone'] ?? $validated['telephone_personne'],
                'statut'     => $validated['statut'],
            ] + $this->donneesProfilPublic($request, $validated) + $fichiers);
        });

        return redirect()
            ->route('admin.enseignants.index')
            ->with('success', "L'enseignant a été mis à jour avec succès.");
    }

    public function destroy(Enseignant $enseignant): RedirectResponse
    {
        $enseignant->loadMissing('user.personne');
        $nom = $enseignant->nom_complet;

        DB::transaction(function () use ($enseignant) {
            $user = $enseignant->user;
            $personne = $enseignant->personne;

            $enseignant->delete();
            $user?->delete();
            $personne?->delete();
        });

        $this->supprimerPhotoTeleversee($enseignant->photo_url);
        $this->supprimerAutorisation($enseignant->autorisation_url);

        return redirect()
            ->route('admin.enseignants.index')
            ->with('success', "L'enseignant « {$nom} » a été supprimé avec succès.");
    }

    /** Téléchargement protégé du scan de l'autorisation (stocké hors du dossier public). */
    public function autorisation(Enseignant $enseignant)
    {
        abort_if(auth()->user()->hasRole(self::ROLE), 403);
        abort_unless(
            $enseignant->autorisation_url && Storage::disk('local')->exists($enseignant->autorisation_url),
            404
        );

        return Storage::disk('local')->response($enseignant->autorisation_url);
    }

    /*
    |--------------------------------------------------------------------------
    | Règles de validation
    |--------------------------------------------------------------------------
    */
    private function reglesEnseignant(): array
    {
        return [
            'specialite' => ['nullable', 'string', 'max:150'],
            'telephone'  => ['nullable', 'string', 'max:20'],
            'statut'     => ['required', 'in:actif,inactif,suspendu'],
        ];
    }

    private function reglesProfilPublic(): array
    {
        return [
            'grade'              => ['nullable', 'string', 'max:150'],
            'biographie'         => ['nullable', 'string', 'max:2000'],
            'competences'        => ['nullable', 'string', 'max:1000'],
            'ordre'              => ['nullable', 'integer', 'min:0', 'max:9999'],
            'est_visible_public' => ['nullable', 'boolean'],
            'photo'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo_publique'     => ['nullable', 'boolean'],
            'date_consentement'  => ['nullable', 'date', 'before_or_equal:today'],
            'autorisation'       => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }

    private function reglesPersonneEtUser(?Enseignant $enseignant = null): array
    {
        $personneId = $enseignant?->personne?->id;
        $userId     = $enseignant?->user?->id;

        return [
            'nationalite_type'    => ['required', 'in:nationale,internationale'],
            'pays_nationalite'    => ['nullable', 'string', 'max:100'],
            'nom'                 => ['required', 'string', 'max:255'],
            'prenom'              => ['required', 'string', 'max:255'],
            'sexe'                => ['required', 'in:M,F'],
            'date_naissance'      => ['required', 'date', 'before:today'],
            'lieu_naissance'      => ['required', 'string', 'max:255'],
            'piece_type'          => ['required', 'in:cnib,passeport'],
            'piece_numero'        => [
                'required',
                'string',
                'max:50',
                'unique:personnes,piece_numero' . ($personneId ? ",{$personneId}" : ''),
            ],
            'telephone_indicatif' => ['nullable', 'string', 'max:6'],
            'telephone_personne'  => ['required', 'string', 'max:20'],
            'adresse'             => ['nullable', 'string', 'max:255'],
            'ville'               => ['nullable', 'string', 'max:100'],
            'pays_residence'      => ['nullable', 'string', 'max:100'],
            'email'               => [
                'required',
                'email',
                'max:255',
                'unique:users,email' . ($userId ? ",{$userId}" : ''),
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Aides
    |--------------------------------------------------------------------------
    */
    private function donneesPersonne(array $v): array
    {
        return [
            'nationalite_type'    => $v['nationalite_type'],
            'pays_nationalite'    => $v['pays_nationalite'] ?? null,
            'nom'                 => $v['nom'],
            'prenom'              => $v['prenom'],
            'sexe'                => $v['sexe'],
            'date_naissance'      => $v['date_naissance'],
            'lieu_naissance'      => $v['lieu_naissance'],
            'piece_type'          => $v['piece_type'],
            'piece_numero'        => $v['piece_numero'],
            'telephone_indicatif' => $v['telephone_indicatif'] ?? '+226',
            'telephone'           => $v['telephone_personne'],
            'adresse'             => $v['adresse'] ?? null,
            'ville'               => $v['ville'] ?? null,
            'pays_residence'      => $v['pays_residence'] ?? 'Burkina Faso',
        ];
    }

    /** Champs texte du profil public (la saisie « a, b, c » devient un tableau). */
    private function donneesProfilPublic(Request $request, array $v): array
    {
        $competences = collect(preg_split('/[,;\n]+/', (string) ($v['competences'] ?? '')))
            ->map(fn($c) => trim($c))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $photoPublique = $request->boolean('photo_publique');

        return [
            'grade'              => $v['grade'] ?? null,
            'biographie'         => $v['biographie'] ?? null,
            'competences'        => $competences,
            'ordre'              => (int) ($v['ordre'] ?? 0),
            'est_visible_public' => $request->boolean('est_visible_public'),
            'photo_publique'     => $photoPublique,
            'date_consentement'  => $photoPublique ? ($v['date_consentement'] ?? null) : ($v['date_consentement'] ?? null),
        ];
    }

    /**
     * Publier une photo n'est possible que si la photo, la date et le scan
     * de l'autorisation sont présents (vérifié à l'activation de la case).
     */
    private function verifierConsentement(Request $request, ?Enseignant $enseignant): ?string
    {
        $active = $request->boolean('photo_publique');
        $dejaActive = (bool) ($enseignant?->photo_publique);

        if (! $active || $dejaActive) {
            return null;
        }

        $aPhoto = $request->hasFile('photo') || filled($enseignant?->photo_url);
        $aScan  = $request->hasFile('autorisation') || filled($enseignant?->autorisation_url);
        $aDate  = $request->filled('date_consentement');

        if (! ($aPhoto && $aScan && $aDate)) {
            return "Pour publier la photo, renseignez la photo, la date de l'autorisation et joignez le scan de l'autorisation signée.";
        }

        return null;
    }

    /** Enregistre photo (public/) et scan (disque privé) ; retourne les colonnes à mettre à jour. */
    private function enregistrerFichiers(Request $request, ?Enseignant $enseignant = null): array
    {
        $colonnes = [];

        if ($request->hasFile('photo')) {
            $fichier = $request->file('photo');
            $nom = Str::uuid() . '.' . $fichier->extension();
            $fichier->move(public_path(self::DOSSIER_PHOTOS), $nom);

            $this->supprimerPhotoTeleversee($enseignant?->photo_url);
            $colonnes['photo_url'] = self::DOSSIER_PHOTOS . '/' . $nom;
        }

        if ($request->hasFile('autorisation')) {
            $this->supprimerAutorisation($enseignant?->autorisation_url);
            $colonnes['autorisation_url'] = $request->file('autorisation')->store('autorisations', 'local');
        }

        return $colonnes;
    }

    /** Ne supprime que les photos téléversées par l'admin (pas les images de démo). */
    private function supprimerPhotoTeleversee(?string $chemin): void
    {
        if ($chemin && str_starts_with($chemin, self::DOSSIER_PHOTOS . '/')) {
            @unlink(public_path($chemin));
        }
    }

    private function supprimerAutorisation(?string $chemin): void
    {
        if ($chemin) {
            Storage::disk('local')->delete($chemin);
        }
    }
}
