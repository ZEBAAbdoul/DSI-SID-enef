@extends('layouts.site')

@section('content')
@php
    $p = $enseignant->personne;
    $nom = $p ? trim($p->prenom.' '.$p->nom) : $enseignant->nom_complet;
    $competences = $enseignant->competences ?? [];
    $estLogo = str_contains(strtolower($enseignant->photo ?? ''), 'logo');
@endphp

<style>
  .ens-page{--c1:#134e2b;--c2:#1f6b3a;--c3:#2f8a4f;--gold:#c9a227;--ink:#16221b;--muted:#66756c;--line:#e4e9e6;--bg:#f6f8f7;background:var(--bg);color:var(--ink)}
  .ens-page *{box-sizing:border-box}

  /* HERO */
  .ens-hero{position:relative;overflow:hidden;color:#fff;padding:52px 0 84px;background:linear-gradient(120deg,var(--c1),var(--c2) 60%,var(--c3))}
  .ens-hero::before{content:"";position:absolute;inset:0;opacity:.07;background-image:radial-gradient(#fff 1.2px,transparent 1.2px);background-size:22px 22px}
  .ens-hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:5px;background:linear-gradient(90deg,var(--gold),#e6c65a,var(--gold))}
  .ens-hero .container{position:relative;z-index:1}
  .ens-crumb{font-size:.85rem;color:rgba(255,255,255,.75);margin-bottom:18px}
  .ens-crumb a{color:#fff;text-decoration:none}.ens-crumb a:hover{text-decoration:underline}
  .ens-eyebrow{display:inline-block;font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:var(--gold);margin-bottom:10px}
  .ens-hero h1{font-size:clamp(1.9rem,3.8vw,2.8rem);font-weight:800;line-height:1.12;margin:0 0 8px}
  .ens-hero .role{color:rgba(255,255,255,.9);font-size:1.1rem;margin:0 0 20px}
  .ens-pill{display:inline-flex;align-items:center;gap:10px;padding:8px 16px;border-radius:999px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);font-weight:600;font-size:.92rem}

  /* MISE EN PAGE */
  .ens-layout{margin-top:-46px;position:relative;z-index:2}
  .ens-detail-grid{display:grid;grid-template-columns:340px minmax(0,1fr);gap:24px;align-items:start}
  @media(max-width:991px){.ens-detail-grid{grid-template-columns:1fr}}

  /* CARTE LATERALE */
  .ens-aside{position:sticky;top:96px;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:0 14px 40px rgba(16,40,28,.10)}
  @media(max-width:991px){.ens-aside{position:static}}
  .ens-aside-top{position:relative;padding:34px 24px 24px;text-align:center;color:#fff;overflow:hidden;background:linear-gradient(160deg,var(--c1),var(--c2));border-bottom:3px solid var(--gold)}
  .ens-aside-top::before{content:"";position:absolute;inset:0;opacity:.08;background-image:radial-gradient(#fff 1.2px,transparent 1.2px);background-size:18px 18px}
  .ens-avatar{position:relative;z-index:1;width:150px;height:150px;border-radius:50%;margin:0 auto 16px;background:#fff;border:4px solid #fff;box-shadow:0 0 0 2px var(--gold),0 12px 28px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;overflow:hidden}
  .ens-avatar img{width:100%;height:100%;object-fit:cover}
  .ens-avatar.is-logo img{width:68%;height:68%;object-fit:contain}
  .ens-aside-top h2{position:relative;z-index:1;font-size:1.2rem;font-weight:800;margin:0 0 6px}
  .ens-aside-top p{position:relative;z-index:1;margin:0;color:rgba(255,255,255,.85);font-size:.9rem}

  .ens-facts{list-style:none;margin:0;padding:8px 24px 6px}
  .ens-facts li{display:flex;gap:14px;padding:15px 0;border-bottom:1px solid var(--line)}
  .ens-facts li:last-child{border-bottom:0}
  .ens-facts .ic{flex:none;width:38px;height:38px;border-radius:10px;background:#eef5f0;color:var(--c2);display:flex;align-items:center;justify-content:center}
  .ens-facts small{display:block;font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--muted)}
  .ens-facts span.v{font-weight:700;font-size:.94rem}

  .ens-actions{display:grid;gap:10px;padding:8px 24px 24px}
  .ens-page .ens-btn{appearance:none;-webkit-appearance:none;display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:11px 14px;border-radius:10px;font-weight:700;font-size:.9rem;line-height:1.3;text-decoration:none;cursor:pointer;transition:.2s;margin:0;text-transform:none;box-shadow:none}
  .ens-page .ens-btn.primary{background:var(--c2);border:1px solid var(--c2);color:#fff}
  .ens-page .ens-btn.primary:hover{background:var(--c1);border-color:var(--c1);color:#fff}
  .ens-page .ens-btn.ghost{background:#fff;border:1px solid var(--line);color:var(--ink)}
  .ens-page .ens-btn.ghost:hover{border-color:var(--c2);color:var(--c2);background:#fff}
  .ens-page .ens-btn:focus-visible{outline:3px solid rgba(31,107,58,.35);outline-offset:2px}

  /* SECTIONS */
  .ens-section{background:#fff;border:1px solid var(--line);border-radius:16px;padding:30px 32px;margin-bottom:24px}
  .ens-section h3{display:flex;align-items:center;gap:12px;font-size:1.15rem;font-weight:800;color:var(--c1);margin:0 0 18px}
  .ens-section h3::before{content:"";width:5px;height:22px;border-radius:3px;background:var(--gold)}
  .ens-section h3 .n{margin-left:auto;font-size:.78rem;font-weight:700;color:var(--muted);background:#f1f5f2;border-radius:999px;padding:4px 12px}
  .ens-bio p{color:#33443a;line-height:1.85;margin:0 0 12px;font-size:1.02rem}
  .ens-bio p:last-child{margin-bottom:0}

  .ens-expertise{display:flex;align-items:center;gap:16px;padding:20px 22px;border-radius:12px;border-left:5px solid var(--gold);background:linear-gradient(90deg,#f3f7f4,#fff)}
  .ens-expertise .ic{flex:none;width:48px;height:48px;border-radius:12px;background:var(--c2);color:#fff;display:flex;align-items:center;justify-content:center}
  .ens-expertise b{font-size:1.1rem;color:var(--c1);line-height:1.35}

  .ens-comp{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px}
  .ens-comp li{display:flex;align-items:center;gap:12px;padding:13px 16px;background:#f6faf7;border:1px solid var(--line);border-radius:10px;font-weight:600;font-size:.94rem;transition:.2s}
  .ens-comp li:hover{border-color:var(--c2);background:#fff;transform:translateY(-2px)}
  .ens-comp .ck{flex:none;width:26px;height:26px;border-radius:50%;background:var(--c2);color:#fff;display:flex;align-items:center;justify-content:center}

  /* AUTRES MEMBRES */
  .ens-more h3{font-size:1.3rem;font-weight:800;margin:46px 0 22px;color:var(--ink)}
  .ens-more-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
  @media(max-width:900px){.ens-more-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
  @media(max-width:560px){.ens-more-grid{grid-template-columns:1fr}}
  .ens-mini{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px;text-decoration:none;color:var(--ink);transition:.25s;height:100%}
  .ens-mini:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(16,40,28,.12);border-color:#cfe0d4;color:var(--ink)}
  .ens-mini .av{flex:none;width:58px;height:58px;border-radius:50%;background:#f3f7f4;box-shadow:0 0 0 2px var(--c2);display:flex;align-items:center;justify-content:center;overflow:hidden}
  .ens-mini .av img{width:70%;height:70%;object-fit:contain}
  .ens-mini .av.photo img{width:100%;height:100%;object-fit:cover}
  .ens-mini b{display:block;font-size:.98rem;line-height:1.3}
  .ens-mini small{color:var(--muted)}

  @media(max-width:640px){.ens-section{padding:24px 20px}.ens-hero{padding:44px 0 76px}}
  @media(prefers-reduced-motion:reduce){.ens-comp li,.ens-mini,.ens-page .ens-btn{transition:none}}
  @media print{.ens-actions,.ens-more,.ens-crumb{display:none!important}.ens-aside{position:static;box-shadow:none}}
</style>

<div class="ens-page">
  <section class="ens-hero">
    <div class="container">
      <nav class="ens-crumb" aria-label="Fil d'Ariane">
        <a href="{{ url('/') }}">Accueil</a> / <a href="{{ route('site.enseignants') }}">Équipe pédagogique</a> / {{ $nom }}
      </nav>
      <span class="ens-eyebrow">École Nationale des Eaux et Forêts</span>
      <h1>{{ $nom }}</h1>
      @if($enseignant->grade)<p class="role">{{ $enseignant->grade }}</p>@endif
      @if($enseignant->specialite)
        <span class="ens-pill">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
          {{ $enseignant->specialite }}
        </span>
      @endif
    </div>
  </section>

  <div class="container ens-layout pb-5">
    <div class="ens-detail-grid">

      {{-- CARTE LATERALE --}}
      <aside>
        <div class="ens-aside">
          <div class="ens-aside-top">
            <div class="ens-avatar {{ $estLogo ? 'is-logo' : '' }}">
              <img src="{{ $enseignant->photo }}" alt="{{ $nom }}">
            </div>
            <h2>{{ $nom }}</h2>
            @if($enseignant->grade)<p>{{ $enseignant->grade }}</p>@endif
          </div>

          <ul class="ens-facts">
            <li>
              <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></span>
              <div><small>Spécialité</small><span class="v">{{ $enseignant->specialite }}</span></div>
            </li>
            @if(count($competences))
              <li>
                <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7L12 3Z"/></svg></span>
                <div><small>Domaines de compétence</small><span class="v">{{ count($competences) }}</span></div>
              </li>
            @endif
            <li>
              <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/></svg></span>
              <div><small>Établissement</small><span class="v">ENEF</span></div>
            </li>
          </ul>

          <div class="ens-actions">
            <a href="{{ route('site.enseignants') }}" class="ens-btn primary">&larr; Retour à l'équipe</a>
            <button type="button" class="ens-btn ghost" id="ensShare" data-url="{{ url()->current() }}">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
              <span id="ensShareLabel">Copier le lien du profil</span>
            </button>
          </div>
        </div>
      </aside>

      {{-- CONTENU --}}
      <div>
        @if($enseignant->biographie)
          <section class="ens-section ens-bio">
            <h3>Présentation</h3>
            @foreach(preg_split('/\R{2,}/', trim($enseignant->biographie)) as $para)
              <p>{!! nl2br(e($para)) !!}</p>
            @endforeach
          </section>
        @endif

        @if($enseignant->specialite)
          <section class="ens-section">
            <h3>Domaine d'expertise</h3>
            <div class="ens-expertise">
              <span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></span>
              <b>{{ $enseignant->specialite }}</b>
            </div>
          </section>
        @endif

        @if(count($competences))
          <section class="ens-section">
            <h3>Compétences <span class="n">{{ count($competences) }}</span></h3>
            <ul class="ens-comp">
              @foreach($competences as $c)
                <li>
                  <span class="ck"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>
                  {{ $c }}
                </li>
              @endforeach
            </ul>
          </section>
        @endif
      </div>
    </div>

    {{-- AUTRES MEMBRES (nécessite $autres envoyé par le contrôleur) --}}
    @if(isset($autres) && $autres->count())
      <div class="ens-more">
        <h3>Autres membres de l'équipe</h3>
        <div class="ens-more-grid">
          @foreach($autres as $a)
            @php
              $ap = $a->personne;
              $an = $ap ? trim($ap->prenom.' '.$ap->nom) : $a->nom_complet;
              $aLogo = str_contains(strtolower($a->photo ?? ''), 'logo');
            @endphp
            <a href="{{ route('site.enseignants.show', $a) }}" class="ens-mini">
              <span class="av {{ $aLogo ? '' : 'photo' }}"><img src="{{ $a->photo }}" alt="{{ $an }}" loading="lazy"></span>
              <span><b>{{ $an }}</b><small>{{ $a->specialite }}</small></span>
            </a>
          @endforeach
        </div>
      </div>
    @endif
<br>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var btn = document.getElementById('ensShare');
  var label = document.getElementById('ensShareLabel');
  if (!btn) return;

  function done() {
    label.textContent = 'Lien copié ✓';
    setTimeout(function () { label.textContent = 'Copier le lien du profil'; }, 2200);
  }

  btn.addEventListener('click', function () {
    var url = btn.getAttribute('data-url');
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(url).then(done);
    } else {
      // Repli pour HTTP / anciens navigateurs
      var t = document.createElement('textarea');
      t.value = url; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      document.body.removeChild(t);
    }
  });
});
</script>
@endsection