<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Secure, auditable and role-based e‑voting built with Laravel">
    <title>{{ config('app.name', 'eVote') }} — Secure Online Voting</title>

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
          <a href="#features" class="hover:text-emerald-600">Features</a>
          <a href="#roles" class="hover:text-emerald-600">Roles</a>
          <a href="#how" class="hover:text-emerald-600">How it works</a>
          <a href="#faq" class="hover:text-emerald-600">FAQ</a>
        </nav>
        <div class="flex items-center gap-3 text-sm">
          @if (Route::has('login'))
            @auth
              <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded border border-zinc-300 hover:bg-zinc-50">Dashboard</a>
            @else
              <a href="{{ route('login') }}" class="px-4 py-2 rounded border border-zinc-300 hover:bg-zinc-50">Log in</a>
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-4 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700">Get Started</a>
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
              <span>Secure • Auditable • Role-based</span>
            </div>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">
              Run fair and secure elections with confidence
            </h1>
            <p class="mt-4 text-zinc-600">
              A modern Laravel-powered voting platform with multi‑role access, tamper‑resistant ballots, and real‑time insights. Built for institutions that care about integrity and transparency.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-5 py-3 rounded bg-emerald-600 text-white hover:bg-emerald-700">Create an account</a>
              @endif
              @if (Route::has('login'))
                <a href="{{ route('login') }}" class="px-5 py-3 rounded border border-zinc-300 hover:bg-zinc-50">Sign in</a>
              @endif
              <a href="#features" class="px-5 py-3 rounded border border-transparent hover:border-zinc-300">Explore features</a>
            </div>
            <dl class="mt-8 grid grid-cols-3 gap-6 text-sm">
              <div>
                <dt class="text-zinc-500">Uptime</dt><dd class="text-lg font-medium">99.9%</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Votes processed</dt><dd class="text-lg font-medium">100k+</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Latency</dt><dd class="text-lg font-medium">Sub‑second</dd>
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
              End‑to‑end encrypted ballots
            </div>
            <div class="absolute -top-4 -right-4 rounded-lg bg-white/70 px-3 py-2 text-xs shadow ring-1 ring-zinc-200 backdrop-blur">
              Real‑time analytics
            </div>
          </div>
        </div>
      </section>

      <!-- Feature highlights -->
      <section id="features" class="border-t border-zinc-200 py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Why choose eVote</h2>
          <p class="mt-2 text-zinc-600">Aligned with your roadmap: roles, audits, analytics, and secure polling.</p>
          <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🔐</div>
              <h3 class="font-medium">One person, one vote</h3>
              <p class="mt-1 text-sm text-zinc-600">Uniqueness enforced per poll with database constraints and server‑side checks.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧩</div>
              <h3 class="font-medium">Role‑based access</h3>
              <p class="mt-1 text-sm text-zinc-600">Admin, Election Officer, Candidate Manager and Voter with fine‑grained permissions.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧾</div>
              <h3 class="font-medium">Audit trail</h3>
              <p class="mt-1 text-sm text-zinc-600">Every critical action is logged to provide full accountability and traceability.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">📊</div>
              <h3 class="font-medium">Analytics & reports</h3>
              <p class="mt-1 text-sm text-zinc-600">Election metrics, candidate stats, and export to CSV/Excel for sharing.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">🧭</div>
              <h3 class="font-medium">Time‑boxed polls</h3>
              <p class="mt-1 text-sm text-zinc-600">Automatic open/close windows ensure votes are only accepted during the poll period.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <div class="mb-3 h-10 w-10 rounded bg-emerald-600/10 text-emerald-700 grid place-content-center">⚙️</div>
              <h3 class="font-medium">Laravel foundation</h3>
              <p class="mt-1 text-sm text-zinc-600">Vite + Tailwind v4, PHPUnit tests, and best‑practice security out of the box.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Roles -->
      <section id="roles" class="py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Built for every stakeholder</h2>
          <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Admin</h3>
              <p class="mt-1 text-sm text-zinc-600">User lifecycle, roles, system settings and global audits.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Election Officer</h3>
              <p class="mt-1 text-sm text-zinc-600">Create polls, approve candidates, monitor progress.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Candidate Manager</h3>
              <p class="mt-1 text-sm text-zinc-600">Maintain candidate profiles, programs and media.</p>
            </div>
            <div class="rounded-xl border border-zinc-200 p-5">
              <h3 class="font-medium">Voter</h3>
              <p class="mt-1 text-sm text-zinc-600">Discover candidates, vote once per poll, view results.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- How it works -->
      <section id="how" class="border-y border-zinc-200 py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">How it works</h2>
          <ol class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4 text-sm">
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Step 1</span>
              <h3 class="mt-1 font-medium">Sign up & assign roles</h3>
              <p class="mt-1 text-zinc-600">Onboard your team and set permissions via role‑based access control.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Step 2</span>
              <h3 class="mt-1 font-medium">Create your election</h3>
              <p class="mt-1 text-zinc-600">Define title, window and candidates. Officers approve submissions.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Step 3</span>
              <h3 class="mt-1 font-medium">Invite voters</h3>
              <p class="mt-1 text-zinc-600">Share links or integrate SSO. Each voter can cast exactly one ballot per poll.</p>
            </li>
            <li class="rounded-xl border border-zinc-200 p-5">
              <span class="text-xs text-zinc-500">Step 4</span>
              <h3 class="mt-1 font-medium">Monitor results</h3>
              <p class="mt-1 text-zinc-600">Real‑time dashboards and exportable reports for transparency.</p>
            </li>
          </ol>
        </div>
      </section>

      <!-- FAQ -->
      <section id="faq" class="py-16">
        <div class="mx-auto max-w-7xl px-6">
          <h2 class="text-2xl font-semibold">Frequently asked questions</h2>
          <div class="mt-8 grid gap-6 md:grid-cols-2">
            <div>
              <h3 class="font-medium">How do you prevent duplicate votes?</h3>
              <p class="mt-1 text-sm text-zinc-600">We enforce a unique constraint on (poll_id, voter_id) and validate on the server to ensure exactly one vote per poll.</p>
            </div>
            <div>
              <h3 class="font-medium">Can we audit actions?</h3>
              <p class="mt-1 text-sm text-zinc-600">Yes, sensitive actions (approvals, updates, role changes) can be recorded to an audit log for review.</p>
            </div>
            <div>
              <h3 class="font-medium">Which roles are available?</h3>
              <p class="mt-1 text-sm text-zinc-600">Admin, Election Officer, Candidate Manager and Voter. Each maps to a set of permissions.</p>
            </div>
            <div>
              <h3 class="font-medium">Is it mobile friendly?</h3>
              <p class="mt-1 text-sm text-zinc-600">Yes. The UI is responsive and optimized for phones, tablets and desktops.</p>
            </div>
          </div>
          <div class="mt-10">
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded bg-emerald-600 px-5 py-3 text-white hover:bg-emerald-700">
                Get Started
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
        <p>© {{ now()->year }} {{ config('app.name', 'eVote') }}. All rights reserved.</p>
        <p>Built with Laravel • Vite • Tailwind CSS</p>
      </div>
    </footer>
  </body>
</html>
