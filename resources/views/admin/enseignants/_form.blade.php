@csrf

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif

<h5 class="mt-2 mb-3">Identité</h5>
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Nom <span class="text-danger">*</span></label>
        <input type="text" name="nom" class="form-control"
               value="{{ old('nom', $enseignant->personne->nom ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Prénom <span class="text-danger">*</span></label>
        <input type="text" name="prenom" class="form-control"
               value="{{ old('prenom', $enseignant->personne->prenom ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Sexe <span class="text-danger">*</span></label>
        <select name="sexe" class="form-select" required>
            <option value="M" @selected(old('sexe', $enseignant->personne->sexe ?? '') === 'M')>Masculin</option>
            <option value="F" @selected(old('sexe', $enseignant->personne->sexe ?? '') === 'F')>Féminin</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
        <input type="date" name="date_naissance" class="form-control"
               value="{{ old('date_naissance', optional($enseignant->personne->date_naissance ?? null)->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-5">
        <label class="form-label">Lieu de naissance <span class="text-danger">*</span></label>
        <input type="text" name="lieu_naissance" class="form-control"
               value="{{ old('lieu_naissance', $enseignant->personne->lieu_naissance ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Nationalité <span class="text-danger">*</span></label>
        <select name="nationalite_type" class="form-select" required>
            <option value="nationale" @selected(old('nationalite_type', $enseignant->personne->nationalite_type ?? 'nationale') === 'nationale')>Nationale</option>
            <option value="internationale" @selected(old('nationalite_type', $enseignant->personne->nationalite_type ?? '') === 'internationale')>Internationale</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Pays de nationalité</label>
        <input type="text" name="pays_nationalite" class="form-control"
               value="{{ old('pays_nationalite', $enseignant->personne->pays_nationalite ?? 'Burkina Faso') }}">
    </div>

</div>

<h5 class="mt-4 mb-3">Pièce d'identité</h5>
<div class="row g-3">

    <div class="col-md-4">
        <label class="form-label">Type de pièce <span class="text-danger">*</span></label>
        <select name="piece_type" class="form-select" required>
            <option value="cnib" @selected(old('piece_type', $enseignant->personne->piece_type ?? '') === 'cnib')>CNIB</option>
            <option value="passeport" @selected(old('piece_type', $enseignant->personne->piece_type ?? '') === 'passeport')>Passeport</option>
        </select>
    </div>

    <div class="col-md-8">
        <label class="form-label">Numéro de la pièce <span class="text-danger">*</span></label>
        <input type="text" name="piece_numero" class="form-control"
               value="{{ old('piece_numero', $enseignant->personne->piece_numero ?? '') }}" required>
    </div>

</div>

<h5 class="mt-4 mb-3">Contact</h5>
<div class="row g-3">

    <div class="col-md-2">
        <label class="form-label">Indicatif</label>
        <input type="text" name="telephone_indicatif" class="form-control"
               value="{{ old('telephone_indicatif', $enseignant->personne->telephone_indicatif ?? '+226') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Téléphone <span class="text-danger">*</span></label>
        <input type="text" name="telephone_personne" class="form-control"
               value="{{ old('telephone_personne', $enseignant->personne->telephone ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $enseignant->user->email ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Ville</label>
        <input type="text" name="ville" class="form-control"
               value="{{ old('ville', $enseignant->personne->ville ?? '') }}">
    </div>

    <div class="col-md-8">
        <label class="form-label">Adresse</label>
        <input type="text" name="adresse" class="form-control"
               value="{{ old('adresse', $enseignant->personne->adresse ?? '') }}">
    </div>

</div>

<h5 class="mt-4 mb-3">Profil enseignant</h5>
<div class="row g-3">

    <div class="col-md-5">
        <label class="form-label">Spécialité</label>
        <input type="text" name="specialite" class="form-control"
               value="{{ old('specialite', $enseignant->specialite ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Grade</label>
        <input type="text" name="grade" class="form-control" maxlength="150"
               placeholder="Ex. Ingénieur des Eaux et Forêts"
               value="{{ old('grade', $enseignant->grade ?? '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Statut <span class="text-danger">*</span></label>
        <select name="statut" class="form-select" required>
            <option value="actif" @selected(old('statut', $enseignant->statut ?? 'actif') === 'actif')>Actif</option>
            <option value="inactif" @selected(old('statut', $enseignant->statut ?? '') === 'inactif')>Inactif</option>
            <option value="suspendu" @selected(old('statut', $enseignant->statut ?? '') === 'suspendu')>Suspendu</option>
        </select>
    </div>

</div>

<h5 class="mt-4 mb-1">Profil public (site web)</h5>
<p class="text-muted small mb-3">Ces informations s'affichent sur la page « Équipe pédagogique » destinée aux candidats.</p>
<div class="row g-3">

    <div class="col-12">
        <label class="form-label">Biographie professionnelle</label>
        <textarea name="biographie" rows="3" class="form-control" maxlength="2000">{{ old('biographie', $enseignant->biographie ?? '') }}</textarea>
    </div>

    @php
        $competencesSaisie = old(
            'competences',
            is_array($enseignant->competences ?? null) ? implode(', ', $enseignant->competences) : ''
        );
    @endphp

    <div class="col-md-9">
        <label class="form-label">Compétences</label>
        <input type="text" name="competences" class="form-control" maxlength="1000"
               placeholder="QGIS, Télédétection, Cartographie"
               value="{{ $competencesSaisie }}">
        <div class="form-text">Séparez les compétences par une virgule.</div>
    </div>

    <div class="col-md-3">
        <label class="form-label">Ordre d'affichage</label>
        <input type="number" name="ordre" min="0" class="form-control"
               value="{{ old('ordre', $enseignant->ordre ?? 0) }}">
        <div class="form-text">Plus petit = affiché en premier.</div>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="est_visible_public" value="0">
            <input type="checkbox" class="form-check-input" id="est_visible_public"
                   name="est_visible_public" value="1"
                   @checked(old('est_visible_public', $enseignant->est_visible_public ?? false))>
            <label class="form-check-label" for="est_visible_public">
                Afficher cet enseignant sur le site public (nom, grade, spécialité, compétences)
            </label>
        </div>
    </div>

</div>

<h6 class="mt-4 mb-3">Photographie</h6>
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Photo (JPG, PNG ou WEBP, 2 Mo max)</label>
        <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
        @if(!empty($enseignant?->photo_url))
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ asset($enseignant->photo_url) }}" alt="Photo actuelle"
                     class="rounded-circle border" style="width:56px;height:56px;object-fit:cover;">
                <span class="small text-muted">Photo actuelle (en choisir une autre la remplace).</span>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <div class="form-check mt-md-4">
            <input type="hidden" name="photo_publique" value="0">
            <input type="checkbox" class="form-check-input" id="photo_publique"
                   name="photo_publique" value="1"
                   @checked(old('photo_publique', $enseignant->photo_publique ?? false))>
            <label class="form-check-label" for="photo_publique">
                Publier la photo sur le site <strong>(autorisation signée reçue)</strong>
            </label>
        </div>
        <div class="form-text">Sans cette case, le logo de l'ENEF est affiché à la place de la photo.</div>
    </div>

    <div class="col-12" id="blocConsentement">
        <div class="border rounded p-3 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Date de l'autorisation</label>
                    <input type="date" name="date_consentement" class="form-control"
                           max="{{ now()->format('Y-m-d') }}"
                           value="{{ old('date_consentement', optional($enseignant->date_consentement ?? null)->format('Y-m-d')) }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Scan de l'autorisation signée (PDF, JPG ou PNG, 4 Mo max)</label>
                    <input type="file" name="autorisation" class="form-control" accept=".pdf,image/jpeg,image/png">
                    @if(!empty($enseignant?->autorisation_url))
                        <div class="form-text">
                            Document enregistré :
                            <a href="{{ route('admin.enseignants.autorisation', $enseignant) }}" target="_blank" rel="noopener">consulter</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.enseignants.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var case_ = document.getElementById('photo_publique');
    var bloc  = document.getElementById('blocConsentement');
    if (!case_ || !bloc) return;

    function maj() { bloc.classList.toggle('d-none', !case_.checked); }
    case_.addEventListener('change', maj);
    maj();
});
</script>