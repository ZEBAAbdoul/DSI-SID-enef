<x-admin title="Formations">

    <div class="container-fluid">

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- En-tête --}}
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">

                    <h3 class="card-title mb-0">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Liste des formations
                    </h3>

                    @unless (auth()->user()->hasRole('user'))
                        <a href="{{ route('admin.formations.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i>
                            Nouvelle formation
                        </a>
                    @endunless

                </div>
            </div>

            <div class="card-body">

                {{-- Filtres --}}
                <form method="GET" action="{{ route('admin.formations.index') }}" class="mb-4">

                    <div class="row">

                        {{-- Recherche --}}
                        <div class="col-md-3">
                            <label>Recherche</label>

                            <div class="input-group">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Titre, résumé, mots-clés..." value="{{ request('search') }}">

                                <div class="input-group-append">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Filière --}}
                        <div class="col-md-2">
                            <label>Filière</label>

                            <select name="filiere_id" class="form-control">
                                <option value="">Toutes</option>

                                @foreach ($filieres as $filiere)
                                    <option value="{{ $filiere->id }}"
                                        {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                        {{ $filiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Catégorie --}}
                        <div class="col-md-2">
                            <label>Catégorie</label>

                            <select name="categorie_id" class="form-control">
                                <option value="">Toutes</option>

                                @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->id }}"
                                        {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Statut --}}
                        <div class="col-md-2">
                            <label>Statut</label>

                            <select name="statut" class="form-control">
                                <option value="">Tous</option>

                                <option value="ouverte" {{ request('statut') == 'ouverte' ? 'selected' : '' }}>
                                    Ouverte
                                </option>

                                <option value="cloturee" {{ request('statut') == 'cloturee' ? 'selected' : '' }}>
                                    Clôturée
                                </option>

                                <option value="brouillon" {{ request('statut') == 'brouillon' ? 'selected' : '' }}>
                                    Brouillon
                                </option>
                            </select>
                        </div>

                        {{-- Pièces --}}
                        <div class="col-md-2">
                            <label>Pièces</label>

                            <select name="pieces" class="form-control">
                                <option value="">Toutes</option>
                                <option value="sans" {{ request('pieces') == 'sans' ? 'selected' : '' }}>
                                    Non configurées
                                </option>
                            </select>
                        </div>

                        {{-- Par page --}}
                        <div class="col-md-1">
                            <label>Afficher</label>

                            <select name="per_page" class="form-control" onchange="this.form.submit()">
                                @foreach ([10, 25, 50, 100] as $valeur)
                                    <option value="{{ $valeur }}"
                                        {{ (string) request('per_page', 10) === (string) $valeur ? 'selected' : '' }}>
                                        {{ $valeur }}
                                    </option>
                                @endforeach
                                <option value="tous" {{ request('per_page') === 'tous' ? 'selected' : '' }}>
                                    Tous
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-filter mr-1"></i>
                            Filtrer
                        </button>

                        <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-redo mr-1"></i>
                            Réinitialiser
                        </a>
                    </div>

                </form>

                {{-- Tableau --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Formation</th>
                                <th>Filière</th>
                                <th>Catégorie</th>
                                <th>Durée</th>
                                <th>Coût</th>
                                <th>Pièces</th>
                                <th>Statut</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($formations as $formation)
                                @php
                                    $nbPieces = $formation->typesPieces->count();
                                    $nbObligatoires = $formation->typesPieces
                                        ->filter(fn($t) => $t->pivot->obligatoire)
                                        ->count();
                                @endphp

                                <tr>

                                    <td>
                                        {{ $formations->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>{{ $formation->titre }}</strong>

                                        @if ($formation->resume)
                                            <div class="small text-muted mt-1">
                                                {{ Str::limit($formation->resume, 80) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>{{ $formation->filiere->nom ?? '—' }}</td>

                                    <td>{{ $formation->categorie->nom ?? '—' }}</td>

                                    <td>{{ $formation->duree ?: '—' }}</td>

                                    <td>{{ $formation->cout_formate }}</td>

                                    {{-- Pièces justificatives --}}
                                    <td>
                                        @if ($nbPieces > 0)
                                            <span class="badge badge-info"
                                                title="{{ $nbObligatoires }} obligatoire(s) sur {{ $nbPieces }}">
                                                <i class="fas fa-file-alt mr-1"></i>
                                                {{ $nbPieces }} pièce{{ $nbPieces > 1 ? 's' : '' }}
                                            </span>
                                        @else
                                            <span class="badge badge-warning" title="Aucune pièce configurée">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Aucune
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge {{ $formation->statut_badge }}">
                                            {{ $formation->statut_libelle }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="btn-group">

                                            {{-- Voir --}}
                                            <a href="{{ route('admin.formations.show', $formation) }}"
                                                class="btn btn-info btn-sm" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            @unless (auth()->user()->hasRole('user'))
                                                {{-- Modifier --}}
                                                <a href="{{ route('admin.formations.edit', $formation) }}"
                                                    class="btn btn-warning btn-sm" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                {{-- Supprimer (ouvre la modal) --}}
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#modalSuppression{{ $formation->id }}" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endunless

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-5">

                                        <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>

                                        <h5>Aucune formation trouvée</h5>

                                        <p class="text-muted">
                                            Aucune formation ne correspond aux critères sélectionnés.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Total + Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        @if ($formations->total() > 0)
                            Affichage de {{ $formations->firstItem() }} à {{ $formations->lastItem() }}
                            sur {{ $formations->total() }} formation(s)
                        @endif
                    </div>

                    @if ($formations->hasPages())
                        <div>
                            {{ $formations->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

    {{-- ============================================================
         MODALS DE CONFIRMATION — SUPPRESSION
    ============================================================ --}}
    @unless (auth()->user()->hasRole('user'))
        @foreach ($formations as $formation)
            <div class="modal fade" id="modalSuppression{{ $formation->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-exclamation-triangle text-danger mr-2"></i>
                                Confirmer la suppression
                            </h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p class="mb-0">
                                Voulez-vous vraiment supprimer la formation
                                « <strong>{{ $formation->titre }}</strong> » ?
                            </p>

                            @if ($formation->sessions_count > 0)
                                <div class="alert alert-warning mt-3 mb-0">
                                    <i class="fas fa-triangle-exclamation mr-1"></i>
                                    Cette formation possède
                                    {{ $formation->sessions_count }} session{{ $formation->sessions_count > 1 ? 's' : '' }}.
                                    La suppression sera refusée tant qu'elles n'auront pas été retirées.
                                </div>
                            @else
                                <p class="text-muted small mb-0 mt-2">
                                    Cette action est irréversible. La configuration des pièces
                                    justificatives sera également supprimée.
                                </p>
                            @endif
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                Annuler
                            </button>

                            <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash mr-1"></i>
                                    Supprimer définitivement
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    @endunless

</x-admin>