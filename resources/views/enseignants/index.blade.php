@extends('layouts.site')

@section('content')
@php
    $specialites = $enseignants->pluck('specialite')->filter()->unique()->values();
    $nbCompetences = $enseignants->flatMap(fn ($e) => $e->competences ?? [])->unique()->count();
@endphp

<style>
  .ens-page{--c1:#134e2b;--c2:#1f6b3a;--c3:#2f8a4f;--gold:#c9a227;--ink:#16221b;--muted:#66756c;--line:#e4e9e6;--bg:#f6f8f7;background:var(--bg);color:var(--ink)}
  .ens-page *{box-sizing:border-box}

  /* HERO */
  .ens-hero{position:relative;overflow:hidden;color:#fff;padding:72px 0 96px;background:linear-gradient(120deg,var(--c1),var(--c2) 60%,var(--c3))}
  .ens-hero::before{content:"";position:absolute;inset:0;opacity:.07;background-image:radial-gradient(#fff 1.2px,transparent 1.2px);background-size:22px 22px}
  .ens-hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:5px;background:linear-gradient(90deg,var(--gold),#e6c65a,var(--gold))}
  .ens-hero .container{position:relative;z-index:1}
  .ens-crumb{font-size:.85rem;color:rgba(255,255,255,.75);margin-bottom:18px}
  .ens-crumb a{color:#fff;text-decoration:none}.ens-crumb a:hover{text-decoration:underline}
  .ens-eyebrow{display:inline-block;font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:var(--gold);margin-bottom:12px}
  .ens-hero h1{font-size:clamp(2rem,4vw,3rem);font-weight:800;line-height:1.1;margin:0 0 14px}
  .ens-hero p.lead{max-width:640px;color:rgba(255,255,255,.88);font-size:1.08rem;margin:0}

  /* STATS */
  .ens-stats{margin-top:-52px;position:relative;z-index:2}
  .ens-stats .box{background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 14px 40px rgba(16,40,28,.10);display:grid;grid-template-columns:repeat(3,1fr)}
  .ens-stat{padding:22px 26px;text-align:center;border-right:1px solid var(--line)}
  .ens-stat:last-child{border-right:0}
  .ens-stat b{display:block;font-size:2rem;font-weight:800;color:var(--c2);line-height:1}
  .ens-stat span{font-size:.82rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em}

  /* TOOLBAR */
  .ens-toolbar{margin:44px 0 26px;display:flex;flex-direction:column;gap:18px}
  .ens-search{position:relative;max-width:520px;width:100%}
  .ens-search svg{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--muted)}
  .ens-search input{width:100%;height:50px;padding:0 18px 0 46px;border:1px solid var(--line);border-radius:999px;background:#fff;font-size:.98rem;outline:none;transition:.2s}
  .ens-search input:focus{border-color:var(--c2);box-shadow:0 0 0 4px rgba(31,107,58,.12)}

  /* PUCES DE FILTRE */
  .ens-page .ens-chips{display:flex;flex-wrap:wrap;gap:8px}
  .ens-page button.ens-chip{appearance:none;-webkit-appearance:none;border:1px solid var(--line);background:#fff;color:var(--ink);padding:8px 16px;border-radius:999px;font-size:.86rem;font-weight:600;line-height:1.3;cursor:pointer;transition:.2s;box-shadow:none;text-transform:none;margin:0}
  .ens-page button.ens-chip:hover{border-color:var(--c2);color:var(--c2);background:#fff}
  .ens-page button.ens-chip.is-active{background:var(--c2);border-color:var(--c2);color:#fff}
  .ens-page button.ens-chip:focus-visible{outline:3px solid rgba(31,107,58,.35);outline-offset:2px}
  .ens-page .ens-item[hidden]{display:none!important}

  .ens-result{font-size:.92rem;color:var(--muted)}.ens-result b{color:var(--ink)}

  /* GRILLE : 2 PAR LIGNE */
  .ens-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
  .ens-grid .ens-empty{grid-column:1/-1}
  @media(max-width:700px){.ens-grid{grid-template-columns:1fr}}

  /* CARTE */
  .ens-item{animation:ensIn .55s ease both;container-type:inline-size}
  @keyframes ensIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}

  .ens-card{position:relative;height:100%;display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;transition:transform .3s,box-shadow .3s,border-color .3s}
  .ens-card:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(16,40,28,.12);border-color:#cfe0d4}

  /* Panneau photo */
  .ens-media{position:relative;display:flex;flex-direction:column;align-items:center;gap:12px;padding:28px 20px 22px;color:#fff;overflow:hidden;
    background:linear-gradient(160deg,var(--c1),var(--c2));border-bottom:3px solid var(--gold)}
  .ens-media::before{content:"";position:absolute;inset:0;opacity:.08;background-image:radial-gradient(#fff 1.2px,transparent 1.2px);background-size:18px 18px}
  .ens-avatar{position:relative;z-index:1;width:112px;height:112px;border-radius:50%;background:#fff;border:4px solid #fff;
    box-shadow:0 0 0 2px var(--gold),0 10px 24px rgba(0,0,0,.28);display:flex;align-items:center;justify-content:center;overflow:hidden}
  .ens-avatar img{width:100%;height:100%;object-fit:cover}
  .ens-avatar.is-logo img{width:68%;height:68%;object-fit:contain}
  .ens-grade{position:relative;z-index:1;font-size:.72rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;line-height:1.3;text-align:center;
    padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3)}

  /* Contenu */
  .ens-content{flex:1;display:flex;flex-direction:column;min-width:0;padding:22px 24px 20px}
  .ens-name{font-size:1.2rem;font-weight:800;line-height:1.25;margin:0 0 16px;color:var(--ink)}
  .ens-spec{border-left:3px solid var(--gold);padding:2px 0 2px 12px;margin-bottom:16px}
  .ens-spec small{display:block;font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--muted)}
  .ens-spec span{font-weight:700;font-size:.95rem;color:var(--c1)}
  .ens-tags{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px}
  .ens-tag{font-size:.76rem;padding:5px 11px;border-radius:999px;background:#eef5f0;color:var(--c1);font-weight:600}
  .ens-tag.more{background:transparent;border:1px dashed #c3d0c8;color:var(--muted)}

  /* Pied de carte */
  .ens-foot{margin-top:auto;padding-top:16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:12px}
  .ens-count{font-size:.8rem;color:var(--muted)}
  .ens-cta{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:999px;background:var(--c2);color:#fff;font-weight:700;font-size:.86rem;text-decoration:none;transition:.25s}
  .ens-cta svg{transition:transform .25s}
  .ens-cta:hover{background:var(--c1);color:#fff}.ens-cta:hover svg{transform:translateX(4px)}

  /* Carte assez large (>= 500px) : disposition horizontale */
  @container (min-width:500px){
    .ens-card{flex-direction:row}
    .ens-media{flex:0 0 210px;justify-content:center;padding:28px 18px;border-bottom:0;border-right:3px solid var(--gold)}
    .ens-content{padding:28px 28px 22px}
  }

  .ens-empty{text-align:center;color:var(--muted);padding:70px 0}

  @media(max-width:640px){.ens-stat{padding:16px 8px}.ens-stat b{font-size:1.5rem}.ens-hero{padding:56px 0 84px}}
  @media(prefers-reduced-motion:reduce){.ens-item{animation:none}.ens-card,.ens-cta,.ens-cta svg{transition:none}}
</style>

<div class="ens-page">
  <section class="ens-hero">
    <div class="container">
      <nav class="ens-crumb" aria-label="Fil d'Ariane"><a href="{{ url('/') }}">Accueil</a> / Équipe pédagogique</nav>
      <span class="ens-eyebrow">École Nationale des Eaux et Forêts</span>
      <h1>Une équipe pédagogique<br>engagée pour votre réussite</h1>
      <p class="lead">Ingénieurs, juristes et experts de terrain : découvrez les compétences des enseignants qui encadreront votre formation à l'ENEF.</p>
    </div>
  </section>

  <div class="container ens-stats">
    <div class="box">
      <div class="ens-stat"><b>{{ $enseignants->count() }}</b><span>Enseignants</span></div>
      <div class="ens-stat"><b>{{ $specialites->count() }}</b><span>Spécialités</span></div>
      <div class="ens-stat"><b>{{ $nbCompetences }}</b><span>Compétences</span></div>
    </div>
  </div>

  <div class="container pb-5">
    <div class="ens-toolbar">
      <div class="ens-search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="search" id="ensSearch" placeholder="Rechercher un nom, une spécialité, une compétence…" aria-label="Rechercher un enseignant">
      </div>

      @if($specialites->count() > 1)
        <div class="ens-chips" role="group" aria-label="Filtrer par spécialité">
          <button type="button" class="ens-chip is-active" data-spec="" aria-pressed="true">Toutes</button>
          @foreach($specialites as $s)
            <button type="button" class="ens-chip" data-spec="{{ \Illuminate\Support\Str::slug($s) }}" aria-pressed="false">{{ $s }}</button>
          @endforeach
        </div>
      @endif

      <div class="ens-result"><b id="ensVisible">{{ $enseignants->count() }}</b> enseignant(s) affiché(s)</div>
    </div>

    <div class="ens-grid" id="ensGrid">
      @forelse($enseignants as $i => $e)
        @php
          $p = $e->personne;
          $nom = $p ? trim($p->prenom.' '.$p->nom) : $e->nom_complet;
          $competences = $e->competences ?? [];
          $estLogo = str_contains(strtolower($e->photo), 'logo');
          $recherche = \Illuminate\Support\Str::lower($nom.' '.$e->specialite.' '.$e->grade.' '.implode(' ', $competences));
        @endphp
        <div class="ens-item"
             style="animation-delay:{{ min($i, 8) * 70 }}ms"
             data-search="{{ $recherche }}"
             data-spec="{{ \Illuminate\Support\Str::slug($e->specialite) }}">
          <article class="ens-card">
            <div class="ens-media">
              <div class="ens-avatar {{ $estLogo ? 'is-logo' : '' }}">
                <img src="{{ $e->photo }}" alt="{{ $nom }}" loading="lazy">
              </div>
              @if($e->grade)<span class="ens-grade">{{ $e->grade }}</span>@endif
            </div>

            <div class="ens-content">
              <h2 class="ens-name">{{ $nom }}</h2>

              <div class="ens-spec">
                <small>Spécialité</small>
                <span>{{ $e->specialite }}</span>
              </div>

              @if(count($competences))
                <div class="ens-tags">
                  @foreach(array_slice($competences, 0, 4) as $c)
                    <span class="ens-tag">{{ $c }}</span>
                  @endforeach
                  @if(count($competences) > 4)
                    <span class="ens-tag more">+{{ count($competences) - 4 }}</span>
                  @endif
                </div>
              @endif

              <div class="ens-foot">
                <span class="ens-count">{{ count($competences) }} compétence{{ count($competences) > 1 ? 's' : '' }}</span>
                <a href="{{ route('site.enseignants.show', $e) }}" class="ens-cta">
                  Consulter le profil
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
              </div>
            </div>
          </article>
        </div>
      @empty
        <p class="ens-empty">Aucun enseignant à afficher pour le moment.</p>
      @endforelse
    </div>
    <br>

    {{-- <p class="ens-empty d-none" id="ensNoResult">Aucun enseignant ne correspond à votre recherche.</p> --}}
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var input   = document.getElementById('ensSearch');
  var items   = Array.prototype.slice.call(document.querySelectorAll('.ens-item'));
  var chips   = Array.prototype.slice.call(document.querySelectorAll('.ens-chip'));
  var counter = document.getElementById('ensVisible');
  var none    = document.getElementById('ensNoResult');
  var spec    = '';

  if (!items.length) return;

  // Minuscules + suppression des accents : "Étude" = "etude"
  function norm(s) {
    return (s || '').toString().toLowerCase()
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }

  function apply() {
    var q = norm(input ? input.value.trim() : ''), n = 0;

    items.forEach(function (el) {
      var okSearch = !q || norm(el.getAttribute('data-search')).indexOf(q) !== -1;
      var okSpec   = !spec || el.getAttribute('data-spec') === spec;
      var show     = okSearch && okSpec;

      el.hidden = !show;
      if (show) n++;
    });

    if (counter) counter.textContent = n;
    if (none) none.classList.toggle('d-none', n !== 0);
  }

  if (input) input.addEventListener('input', apply);

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) {
        c.classList.remove('is-active');
        c.setAttribute('aria-pressed', 'false');
      });
      chip.classList.add('is-active');
      chip.setAttribute('aria-pressed', 'true');
      spec = chip.getAttribute('data-spec') || '';
      apply();
    });
  });
});
</script>
@endsection