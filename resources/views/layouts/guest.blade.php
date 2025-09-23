<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'eVote') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-white">
            <div class="mx-auto max-w-7xl px-6 py-8">
                <div class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <span class="inline-grid h-10 w-10 place-content-center rounded bg-emerald-600 text-white font-bold">e</span>
                        <span class="text-lg font-semibold">{{ config('app.name', 'eVote') }}</span>
                    </a>
                    <a href="{{ route('landing') }}" class="text-sm text-emerald-700 hover:text-emerald-800">Retour au site</a>
                </div>

                <div class="mt-8 flex items-center justify-center min-h-[calc(100vh-200px)]">
                    <div class="grid items-center gap-10 lg:grid-cols-2 max-w-4xl mx-auto">
                        <div class="hidden lg:block">
                            <div class="rounded-2xl border border-emerald-200/60 bg-white p-6 shadow-sm">
                                <div class="rounded-lg bg-gradient-to-br from-emerald-100 via-emerald-50 to-white p-8">
                                    <h1 class="text-2xl font-semibold text-emerald-700">Élections sécurisées, simplifiées</h1>
                                    <p class="mt-2 text-sm text-gray-600">Votez une seule fois par sondage, audits transparents, accès basé sur les rôles pour les Admins, Officiers, Managers et Électeurs.</p>
                                    <div class="mt-6 grid place-content-center">
                                        <svg width="180" height="180" viewBox="0 0 200 200" class="text-emerald-600">
                                            <g fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="25" y="40" width="150" height="120" rx="12"/>
                                                <path d="M50 80h100M50 110h100M50 140h48"/>
                                                <path d="M95 60l18 18 32-38"/>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="w-full sm:max-w-md mx-auto px-6 py-6 bg-white shadow-md overflow-hidden rounded-2xl border border-gray-100">
                                {{ $slot }}
                            </div>
                            <p class="mt-4 text-center text-xs text-gray-500">En continuant, vous acceptez nos conditions et confirmez que vous êtes éligible à voter.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
