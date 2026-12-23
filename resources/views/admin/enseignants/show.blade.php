<x-admin title="Détail de l'enseignant">

    <style>
  .liste-blanche .list-group-item,
  .liste-blanche .list-group-item span {
      background: #fff !important;
      color: #000 !important;
  }
</style>
    @php
        $p = $enseignant->personne;
        $competences = $enseignant->competences ?? [];
        $visiblePublic = $enseignant->est_visible_public && $enseignant->statut === 'actif';
    @endphp

    <div class="container-fluid py-4">

        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <a href="{{ route('admin.enseignants.index') }}" class="text-decoration-none small">
                    <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                </a>
                <h1 class="h3 fw-bold mt-2 mb-1">{{ $enseignant->nom_complet }}</h1>
                <p class="text-muted mb-0">
                    <span class="font-monospace">{{ $enseignant->matricule }}</span>
                    <span class="badge {{ $enseignant->statut_badge }} ms-2">{{ $enseignant->statut_libelle }}</span>
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if($visiblePublic)
                    <a href="{{ route('site.enseignants.show', $enseignant) }}" target="_blank" rel="noopener"
                       class="btn btn-outline-success">
                        <i class="fas fa-up-right-from-square me-1"></i> Voir sur le site
                    </a>
                @endif

                @if(!auth()->user()->hasRole('enseignant'))
                    <a href="{{ route('admin.enseignants.edit', $enseignant) }}" class="btn btn-primary">
                        <i class="fas fa-pen me-1"></i> Modifier
                    </a>
                @endif
            </div>
        </div>

        <div class="row g-4">

            {{-- Colonne gauche : carte profil --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body p-4">
                        <img src="{{ $enseignant->photo }}" alt="{{ $enseignant->nom_complet }}"
                             class="rounded-circle border mb-3"
                             style="width:140px;height:140px;object-fit:cover;background:#f6f8f7;">

                        <h2 class="h5 fw-bold mb-1">{{ $enseignant->nom_complet }}</h2>
                        @if($enseignant->grade)
                            <p class="text-muted mb-1">{{ $enseignant->grade }}</p>
                        @endif
                        <p class="mb-3">{{ $enseignant->specialite ?? '—' }}</p>

                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            @if($visiblePublic)
                                <span class="badge bg-success">Visible sur le site</span>
                            @else
                                <span class="badge bg-secondary">Masqué sur le site</span>
                            @endif

                            @if($enseignant->photo_publique)
                                <span class="badge bg-success">Photo publiée</span>
                            @else
                                <span class="badge bg-secondary">Logo affiché</span>
                            @endif
                        </div>
                    </div>

                    <ul class="list-group list-group-flush text-start">
    <li class="list-group-item d-flex justify-content-between"
        style="background:#fff !important;color:#000 !important;">
        <span style="color:#000 !important;">Email</span>
        <span class="fw-semibold" style="color:#000 !important;">{{ $enseignant->user->email }}</span>
    </li>
    <li class="list-group-item d-flex justify-content-between"
        style="background:#fff !important;color:#000 !important;">
        <span style="color:#000 !important;">Téléphone</span>
        <span class="fw-semibold" style="color:#000 !important;">{{ $enseignant->telephone ?? '—' }}</span>
    </li>
    <li class="list-group-item d-flex justify-content-between"
        style="background:#fff !important;color:#000 !important;">
        <span style="color:#000 !important;">Ordre d'affichage</span>
        <span class="fw-semibold" style="color:#000 !important;">{{ $enseignant->ordre }}</span>
    </li>
    <li class="list-group-item d-flex justify-content-between"
        style="background:#fff !important;color:#000 !important;">
        <span style="color:#000 !important;">Créé le</span>
        <span class="fw-semibold" style="color:#000 !important;">{{ $enseignant->created_at?->format('d/m/Y') }}</span>
    </li>
</ul>
                </div>
            </div>

            {{-- Colonne droite --}}
            <div class="col-lg-8">

                {{-- Identité --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-id-card text-success me-2"></i>Identité
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted fw-normal">Nom</dt>
                            <dd class="col-sm-8">{{ $p->nom ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Prénom</dt>
                            <dd class="col-sm-8">{{ $p->prenom ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Sexe</dt>
                            <dd class="col-sm-8">{{ ($p->sexe ?? null) === 'F' ? 'Féminin' : (($p->sexe ?? null) === 'M' ? 'Masculin' : '—') }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Naissance</dt>
                            <dd class="col-sm-8">
                                {{ optional($p->date_naissance ?? null)->format('d/m/Y') ?? '—' }}
                                @if(!empty($p->lieu_naissance)) à {{ $p->lieu_naissance }} @endif
                            </dd>

                            <dt class="col-sm-4 text-muted fw-normal">Nationalité</dt>
                            <dd class="col-sm-8">
                                {{ ucfirst($p->nationalite_type ?? '—') }}
                                @if(!empty($p->pays_nationalite)) ({{ $p->pays_nationalite }}) @endif
                            </dd>

                            <dt class="col-sm-4 text-muted fw-normal">Pièce d'identité</dt>
                            <dd class="col-sm-8">
                                {{ strtoupper($p->piece_type ?? '—') }}
                                @if(!empty($p->piece_numero))
                                    <span class="font-monospace">· {{ $p->piece_numero }}</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>

                {{-- Contact --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-address-book text-success me-2"></i>Contact
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted fw-normal">Téléphone personnel</dt>
                            <dd class="col-sm-8">{{ trim(($p->telephone_indicatif ?? '').' '.($p->telephone ?? '')) ?: '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                            <dd class="col-sm-8">{{ $enseignant->user->email }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Adresse</dt>
                            <dd class="col-sm-8">
                                {{ collect([$p->adresse ?? null, $p->ville ?? null, $p->pays_residence ?? null])->filter()->implode(', ') ?: '—' }}
                            </dd>
                        </dl>
                    </div>
                </div>

                {{-- Profil public --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-globe text-success me-2"></i>Profil public
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted fw-normal">Grade</dt>
                            <dd class="col-sm-8">{{ $enseignant->grade ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Spécialité</dt>
                            <dd class="col-sm-8">{{ $enseignant->specialite ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Biographie</dt>
                            <dd class="col-sm-8">{{ $enseignant->biographie ?: '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Compétences</dt>
                            <dd class="col-sm-8">
                                @forelse($competences as $c)
                                    <span class="badge bg-light text-dark border me-1 mb-1">{{ $c }}</span>
                                @empty
                                    —
                                @endforelse
                            </dd>
                        </dl>
                    </div>
                </div>

                {{-- Consentement --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-file-signature text-success me-2"></i>Consentement de publication
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted fw-normal">Photo publiée</dt>
                            <dd class="col-sm-8">
                                @if($enseignant->photo_publique)
                                    <span class="badge bg-success">Oui</span>
                                @else
                                    <span class="badge bg-secondary">Non</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4 text-muted fw-normal">Date de l'autorisation</dt>
                            <dd class="col-sm-8">{{ optional($enseignant->date_consentement)->format('d/m/Y') ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted fw-normal">Document signé</dt>
                            <dd class="col-sm-8">
                                @if($enseignant->autorisation_url)
                                    <a href="{{ route('admin.enseignants.autorisation', $enseignant) }}"
                                       target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-file-pdf me-1"></i> Consulter le scan
                                    </a>
                                @else
                                    <span class="text-muted">Aucun document enregistré</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-admin>