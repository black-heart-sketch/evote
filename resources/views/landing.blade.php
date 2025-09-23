<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Vote électronique sécurisé, auditable et basé sur les rôles, construit avec Laravel">
    <title>{{ config('app.name', 'eVote') }} — Vote en ligne sécurisé</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="min-h-screen bg-white text-zinc-900 antialiased">
    <header class="sticky top-0 z-30 w-full border-b border-zinc-200/70 bg-white/80 backdrop-blur">
      <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
          <div class="h-8 w-8 rounded bg-emerald-500 grid place-content-center text-white font-bold">e</div>
          <span class="font-semibold">{{ config('app.name', 'eVote') }}</span>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm">
          <a href="#features" class="hover:text-emerald-600">Fonctionnalités</a>
          <a href="#roles" class="hover:text-emerald-600">Rôles</a>
          <a href="#how" class="hover:text-emerald-600">Fonctionnement</a>
          <a href="#faq" class="hover:text-emerald-600">FAQ</a>
        </nav>
        <div class="flex items-center gap-3 text-sm">
          @if (Route::has('login'))
            @auth
              <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded border border-zinc-300 hover:bg-zinc-50">Tableau de bord</a>
            @else
              <a href="{{ route('login') }}" class="px-4 py-2 rounded border border-zinc-300 hover:bg-zinc-50">Se connecter</a>
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-4 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700">Commencer</a>
              @endif
            @endauth
          @endif
        </div>
      </div>
    </header>

    <main>
      <!-- Hero -->
      <section class="relative isolate overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200/60 bg-emerald-50 px-3 py-1 text-xs text-emerald-700">
              <span>Sécurisé • Auditable • Basé sur les rôles</span>
            </div>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">
              Organisez des élections justes et sécurisées en toute confiance
            </h1>
            <p class="mt-4 text-zinc-600">
              Une plateforme de vote moderne propulsée par Laravel, avec accès multi‑rôles, bulletins infalsifiables et analyses en temps réel. Conçue pour les institutions attachées à l’intégrité et à la transparence.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-5 py-3 rounded bg-emerald-600 text-white hover:bg-emerald-700">Créer un compte</a>
              @endif
              @if (Route::has('login'))
                <a href="{{ route('login') }}" class="px-5 py-3 rounded border border-zinc-300 hover:bg-zinc-50">Se connecter</a>
              @endif
              <a href="#features" class="px-5 py-3 rounded border border-transparent hover:border-zinc-300">Découvrir les fonctionnalités</a>
            </div>
            <dl class="mt-8 grid grid-cols-3 gap-6 text-sm">
              <div>
                <dt class="text-zinc-500">Disponibilité</dt><dd class="text-lg font-medium">99,9%</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Votes traités</dt><dd class="text-lg font-medium">100k+</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Latence</dt><dd class="text-lg font-medium">Inférieure à la seconde</dd>
              </div>
            </dl>
          </div>
          <div class="relative">
            <div class="aspect-[4/3] w-full rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
              <div class="h-full w-full rounded-lg bg-gradient-to-br from-emerald-100 via-emerald-50 to-white grid place-content-center">
                <svg width="200" height="200" viewBox="0 0 200 200" class="text-emerald-600">
                  <g fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="25" y="40" width="150" height="120" rx="12"/>
                    <path d="M50 80h100M50 110h100M50 140h48"/>
                    <path d="M95 60l18 18 32-38"/>
                  </g>
                </svg>
              </div>
            </div>
            <div class="absolute -bottom-4 -left-4 rounded-lg bg-white/70 px-3 py-2 text-xs shadow ring-1 ring-zinc-200 backdrop-blur">
              Bulletins chiffrés de bout en bout
            </div>
            <div class="absolute -top-4 -right-4 rounded-lg bg-white/70 px-3 py-2 text-xs shadow ring-1 ring-zinc-200 backdrop-blur">
              Analyses en temps réel
            </div>
          </div>
        </div>
      </section>

      <!-- Feature highlights -->
      <section id="features" class="border-t border-zinc-200 py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Pourquoi choisir eVote</h2>
          <p class="mt-2 text-zinc-600">Aligné avec votre feuille de route : rôles, audits, analyses et scrutins sécurisés.</p>
          <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🔐</div>
              <h3 class="font-medium">Une personne, un vote</h3>
              <p class="mt-1 text-sm text-zinc-600">Unicité garantie par scrutin via contraintes en base et validations serveur.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧩</div>
              <h3 class="font-medium">Accès basé sur les rôles</h3>
              <p class="mt-1 text-sm text-zinc-600">Administrateur, Agent électoral, Gestionnaire de candidats et Votant avec permissions fines.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧾</div>
              <h3 class="font-medium">Journal d’audit</h3>
              <p class="mt-1 text-sm text-zinc-600">Chaque action critique est enregistrée pour assurer responsabilité et traçabilité.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">📊</div>
              <h3 class="font-medium">Analyses et rapports</h3>
              <p class="mt-1 text-sm text-zinc-600">Indicateurs d’élection, statistiques des candidats et export CSV/Excel pour le partage.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧭</div>
              <h3 class="font-medium">Scrutins à durée limitée</h3>
              <p class="mt-1 text-sm text-zinc-600">Ouverture/fermeture automatiques assurent l’acceptation des votes uniquement pendant la période du scrutin.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">⚙️</div>
              <h3 class="font-medium">Fondation Laravel</h3>
              <p class="mt-1 text-sm text-zinc-600">Vite + Tailwind v4, tests PHPUnit et meilleures pratiques de sécurité intégrées.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Roles -->
      <section id="roles" class="py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Conçu pour chaque partie prenante</h2>
          <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Administrateur</h3>
              <p class="mt-1 text-sm text-zinc-600">Cycle de vie utilisateur, rôles, paramètres système et audits globaux.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Agent électoral</h3>
              <p class="mt-1 text-sm text-zinc-600">Créer des scrutins, approuver des candidats, suivre l’avancement.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Gestionnaire de candidats</h3>
              <p class="mt-1 text-sm text-zinc-600">Gérer les profils candidats, programmes et médias.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Votant</h3>
              <p class="mt-1 text-sm text-zinc-600">Découvrir les candidats, voter une fois par scrutin, consulter les résultats.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- How it works -->
      <section id="how" class="border-y border-zinc-200 py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Fonctionnement</h2>
          <ol class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4 text-sm">
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Étape 1</span>
              <h3 class="mt-1 font-medium">Créer un compte et attribuer des rôles</h3>
              <p class="mt-1 text-zinc-600">Intégrez votre équipe et définissez les permissions via le contrôle d’accès basé sur les rôles.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Étape 2</span>
              <h3 class="mt-1 font-medium">Créer votre élection</h3>
              <p class="mt-1 text-zinc-600">Définissez le titre, la période et les candidats. Les agents approuvent les soumissions.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Étape 3</span>
              <h3 class="mt-1 font-medium">Inviter les votants</h3>
              <p class="mt-1 text-zinc-600">Partagez des liens ou intégrez un SSO. Chaque votant peut déposer exactement un bulletin par scrutin.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Étape 4</span>
              <h3 class="mt-1 font-medium">Suivre les résultats</h3>
              <p class="mt-1 text-zinc-600">Tableaux de bord en temps réel et rapports exportables pour plus de transparence.</p>
            </li>
          </ol>
        </div>
      </section>

      <!-- FAQ -->
      <section id="faq" class="py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Foire aux questions</h2>
          <div class="mt-8 grid gap-6 md:grid-cols-2">
            <div>
              <h3 class="font-medium">Comment empêchez‑vous les votes en double ?</h3>
              <p class="mt-1 text-sm text-zinc-600">Nous imposons une contrainte d’unicité sur (poll_id, voter_id) et validons côté serveur afin d’assurer un seul vote par scrutin.</p>
            </div>
            <div>
              <h3 class="font-medium">Pouvons‑nous auditer les actions ?</h3>
              <p class="mt-1 text-sm text-zinc-600">Oui, les actions sensibles (approbations, mises à jour, changements de rôles) peuvent être consignées dans un journal d’audit.</p>
            </div>
            <div>
              <h3 class="font-medium">Quels rôles sont disponibles ?</h3>
              <p class="mt-1 text-sm text-zinc-600">Administrateur, Agent électoral, Gestionnaire de candidats et Votant. Chacun correspond à un ensemble d’autorisations.</p>
            </div>
            <div>
              <h3 class="font-medium">Est‑ce adapté au mobile ?</h3>
              <p class="mt-1 text-sm text-zinc-600">Oui. L’interface est réactive et optimisée pour téléphones, tablettes et ordinateurs.</p>
            </div>
          </div>
          <div class="mt-10">
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded bg-emerald-600 px-5 py-3 text-white hover:bg-emerald-700">
                Commencer
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                  <path d="M13.5 4.5l6 6-6 6m6-6H4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </a>
            @endif
          </div>
        </div>
      </section>
    </main>

    <footer class="border-t border-zinc-200 py-10 text-sm text-zinc-600">
      <div class="mx-auto max-w-7xl px-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p>© {{ now()->year }} {{ config('app.name', 'eVote') }}. Tous droits réservés.</p>
        <p>Propulsé par Laravel • Vite • Tailwind CSS</p>
      </div>
    </footer>
  </body>
</html>
