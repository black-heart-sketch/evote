@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Détails du candidat') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ $candidate->name }}</h3>
                        <p class="text-sm text-gray-500">Informations détaillées sur ce candidat.</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <!-- Informations de base -->
                        <div>
                            <h4 class="font-semibold mb-3">Informations de base</h4>
                            <div class="space-y-2">
                                <p><strong>Nom :</strong> {{ $candidate->name }}</p>
                                <p><strong>Poste :</strong> {{ $candidate->position }}</p>
                                <p><strong>Parti :</strong> {{ $candidate->party }}</p>
                                <p><strong>Circonscription :</strong> {{ $candidate->constituency }}</p>
                                <p><strong>Slogan :</strong> {{ $candidate->slogan }}</p>
                                <p><strong>Créé par :</strong> {{ $candidate->creator->name ?? 'Inconnu' }}</p>
                                <p><strong>Gestionnaire de candidat :</strong> {{ $candidate->candidateManager->name ?? 'Non assigné' }}</p>
                                <p><strong>Date de création :</strong> {{ $candidate->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <!-- Informations de campagne -->
                        <div>
                            <h4 class="font-semibold mb-3">Informations sur la campagne</h4>
                            <div class="space-y-2">
                                <p><strong>Période de campagne :</strong>
                                    @if($candidate->start_date && $candidate->end_date)
                                        {{ $candidate->start_date->format('d M Y') }} - {{ $candidate->end_date->format('d M Y') }}
                                    @else
                                        Non spécifiée
                                    @endif
                                </p>
                                <p><strong>Programme :</strong> {{ $candidate->program ?: 'Non fourni' }}</p>
                                <p><strong>Description de la campagne :</strong> {{ $candidate->campaign_description ?: 'Non fournie' }}</p>
                                @if($candidate->photo_path)
                                    <p><strong>Photo :</strong> <img src="{{ asset('storage/' . $candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-32 h-32 object-cover rounded"></p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Scrutins -->
                    @if($candidate->polls->count() > 0)
                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Scrutins associés ({{ $candidate->polls->count() }})</h4>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach($candidate->polls as $poll)
                                    <div class="border border-gray-200 rounded p-3">
                                        <p class="font-medium">{{ $poll->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $poll->description }}</p>
                                        <p class="text-xs text-gray-400">{{ $poll->start_date->format('d M Y') }} - {{ $poll->end_date->format('d M Y') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Votes -->
                    @if($candidate->votes->count() > 0)
                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Historique des votes ({{ $candidate->votes->count() }} votes)</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Électeur</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scrutin</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($candidate->votes as $vote)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $vote->voter->name }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $vote->poll->title }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $vote->created_at->format('d M Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Bouton retour -->
                    <div class="mt-8">
                        <a href="{{ route('admin.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                            Retour à la liste des candidats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
