<x-admin>
    @section('title', 'Modifier la formation')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier la formation
                </h3>
            </div>

            <form action="{{ route('admin.formations.update', $formation) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Veuillez corriger les erreurs suivantes :
                            </strong>

                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">

                        {{-- Catégorie --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Catégorie <span class="text-danger">*</span>
                                </label>

                                <select name="categorie_id"
                                    class="form-control @error('categorie_id') is-invalid @enderror" required>

                                    <option value="">-- Sélectionner --</option>

                                    @foreach ($categories as $categorie)
                                        <option value="{{ $categorie->id }}"
                                            {{ old('categorie_id', $formation->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                            {{ $categorie->nom }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('categorie_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Statut --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Statut <span class="text-danger">*</span>
                                </label>

                                <select name="statut" class="form-control @error('statut') is-invalid @enderror"
                                    required>

                                    <option value="brouillon"
                                        {{ old('statut', $formation->statut) == 'brouillon' ? 'selected' : '' }}>
                                        Brouillon
                                    </option>

                                    <option value="ouverte"
                                        {{ old('statut', $formation->statut) == 'ouverte' ? 'selected' : '' }}>
                                        Ouverte
                                    </option>

                                    <option value="cloturee"
                                        {{ old('statut', $formation->statut) == 'cloturee' ? 'selected' : '' }}>
                                        Clôturée
                                    </option>

                                </select>

                                @error('statut')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Titre --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Titre <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="titre" value="{{ old('titre', $formation->titre) }}"
                                    class="form-control @error('titre') is-invalid @enderror" required>

                                @error('titre')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Filière --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Filière</label>

                                <select name="filiere_id"
                                    class="form-control @error('filiere_id') is-invalid @enderror">

                                    <option value="">-- Aucune filière --</option>

                                    @foreach ($filieres as $filiere)
                                        <option value="{{ $filiere->id }}"
                                            {{ old('filiere_id', $formation->filiere_id) == $filiere->id ? 'selected' : '' }}>
                                            {{ $filiere->nom }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('filiere_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Résumé --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Résumé</label>

                                <textarea name="resume" rows="3" class="form-control @error('resume') is-invalid @enderror">{{ old('resume', $formation->resume) }}</textarea>

                                @error('resume')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Objectifs --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Objectifs</label>

                                <textarea name="objectifs" rows="5" class="form-control @error('objectifs') is-invalid @enderror">{{ old('objectifs', $formation->objectifs) }}</textarea>

                                @error('objectifs')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Contenu --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Contenu du programme</label>

                                <textarea name="contenu_programme" rows="5"
                                    class="form-control @error('contenu_programme') is-invalid @enderror">{{ old('contenu_programme', $formation->contenu_programme) }}</textarea>

                                @error('contenu_programme')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Durée --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Durée</label>

                                <input type="text" name="duree" value="{{ old('duree', $formation->duree) }}"
                                    class="form-control @error('duree') is-invalid @enderror">

                                @error('duree')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Coût --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Coût indicatif (FCFA)</label>

                                <input type="number" name="cout_indicatif"
                                    value="{{ old('cout_indicatif', $formation->cout_indicatif) }}" min="0"
                                    step="0.01" class="form-control @error('cout_indicatif') is-invalid @enderror">

                                @error('cout_indicatif')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Public cible --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Public cible</label>

                                <textarea name="public_cible" rows="3" class="form-control @error('public_cible') is-invalid @enderror">{{ old('public_cible', $formation->public_cible) }}</textarea>

                                @error('public_cible')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Mots-clés --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mots-clés</label>

                                <input type="text" name="mots_cles"
                                    value="{{ old('mots_cles', $formation->mots_cles) }}"
                                    class="form-control @error('mots_cles') is-invalid @enderror">

                                <small class="form-text text-muted">
                                    Séparez les mots-clés par des virgules.
                                </small>

                                @error('mots_cles')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Image</label>

                                @if ($formation->image_url)
                                    <div class="mb-2">
                                        <img src="{{ asset($formation->image_url) }}" alt="{{ $formation->titre }}"
                                            class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                @endif

                                <input type="file" name="image"
                                    class="form-control-file @error('image') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <small class="form-text text-muted">
                                    Laisser vide pour conserver l'image actuelle.
                                </small>

                                @error('image')
                                    <span class="text-danger d-block">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>

                        {{-- ==========================================================
                             Pièces justificatives à fournir pour cette formation
                        =========================================================== --}}
                        @php
                            // Pièces actuellement rattachées à la formation (id du type => modèle avec pivot)
                            $selection = $formation->typesPieces->keyBy('id');
                        @endphp

                        <div class="col-md-12">
                            <div class="card card-outline card-primary mt-2">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-file-upload mr-2"></i>
                                        Pièces justificatives à fournir
                                    </h5>
                                </div>

                                <div class="card-body">
                                    <p class="text-muted">
                                        Pour chaque pièce, indiquez si le candidat doit la joindre à son inscription
                                        à cette formation, et si elle est obligatoire.
                                    </p>

                                    @forelse ($tousTypesPieces as $tp)
                                        @php
                                            $sel = $selection->get($tp->id);
                                            $modeInitial = $sel
                                                ? ($sel->pivot->obligatoire ? 'obligatoire' : 'facultatif')
                                                : '';
                                            $mode = old("pieces.{$tp->id}.mode", $modeInitial);
                                        @endphp

                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-7">
                                                <label for="tp-{{ $tp->id }}" class="mb-0">
                                                    {{ $tp->libelle }}
                                                </label>
                                            </div>

                                            <div class="col-md-5">
                                                <select name="pieces[{{ $tp->id }}][mode]"
                                                    id="tp-{{ $tp->id }}"
                                                    class="form-control form-control-sm">
                                                    <option value="" {{ $mode === '' ? 'selected' : '' }}>
                                                        Non demandée
                                                    </option>
                                                    <option value="obligatoire"
                                                        {{ $mode === 'obligatoire' ? 'selected' : '' }}>
                                                        Obligatoire
                                                    </option>
                                                    <option value="facultatif"
                                                        {{ $mode === 'facultatif' ? 'selected' : '' }}>
                                                        Facultatif
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            Aucun type de pièce n'est configuré. Ajoutez-en d'abord dans les paramètres.
                                        </div>
                                    @endforelse

                                    @error('pieces')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="card-footer">

                    <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="fas fa-save mr-1"></i>
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>

    </div>
</x-admin>