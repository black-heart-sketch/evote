@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Détails du Candidat') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-medium text-emerald-700">{{ $candidate->name }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($candidate->approval_status === 'approved') bg-green-100 text-green-800
                                @elseif($candidate->approval_status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($candidate->approval_status === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($candidate->approval_status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-3">
                        <!-- Colonne de gauche -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Informations de base -->
                            <div>
                                <h4 class="font-semibold mb-3">Informations de base</h4>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <span class="font-medium">Poste :</span>
                                        <p>{{ $candidate->position }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Parti :</span>
                                        <p>{{ $candidate->party }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Circonscription :</span>
                                        <p>{{ $candidate->constituency }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Créé le :</span>
                                        <p>{{ $candidate->created_at->format('d M, Y H:i') }}</p>
                                    </div>
                                    @if($candidate->start_date)
                                        <div>
                                            <span class="font-medium">Début de campagne :</span>
                                            <p>{{ $candidate->start_date->format('d M, Y') }}</p>
                                        </div>
                                    @endif
                                    @if($candidate->end_date)
                                        <div>
                                            <span class="font-medium">Fin de campagne :</span>
                                            <p>{{ $candidate->end_date->format('d M, Y') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Informations sur la campagne -->
                            @if($candidate->slogan || $candidate->program || $candidate->campaign_description)
                                <div>
                                    <h4 class="font-semibold mb-3">Informations sur la campagne</h4>
                                    <div class="space-y-3">
                                        @if($candidate->slogan)
                                            <div>
                                                <span class="font-medium">Slogan :</span>
                                                <p class="italic">"{{ $candidate->slogan }}"</p>
                                            </div>
                                        @endif
                                        @if($candidate->program)
                                            <div>
                                                <span class="font-medium">Programme politique :</span>
                                                <p>{{ $candidate->program }}</p>
                                            </div>
                                        @endif
                                        @if($candidate->campaign_description)
                                            <div>
                                                <span class="font-medium">Description de la campagne :</span>
                                                <p>{{ $candidate->campaign_description }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Sondages associés -->
                            @if($candidate->polls->count() > 0)
                                <div>
                                    <h4 class="font-semibold mb-3">Sondages associés ({{ $candidate->polls->count() }})</h4>
                                    <div class="space-y-3">
                                        @foreach($candidate->polls as $poll)
                                            <div class="border border-gray-200 rounded p-3">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h5 class="font-medium">{{ $poll->title }}</h5>
                                                        <p class="text-sm text-gray-600">{{ $poll->description }}</p>
                                                        <p class="text-xs text-gray-500">{{ $poll->start_date->format('d M, Y') }} - {{ $poll->end_date->format('d M, Y') }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="text-sm font-medium">{{ $poll->votes_count }} votes</span>
                                                        <p class="text-xs text-gray-500">{{ $poll->candidates_count }} candidats</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Informations sur l'approbation -->
                            @if($candidate->approval_status !== 'pending')
                                <div>
                                    <h4 class="font-semibold mb-3">Informations sur l'approbation</h4>
                                    <div class="space-y-2">
                                        <p><span class="font-medium">Statut :</span> {{ ucfirst($candidate->approval_status) }}</p>
                                        @if($candidate->approver)
                                            <p><span class="font-medium">Examiné par :</span> {{ $candidate->approver->name }}</p>
                                        @endif
                                        @if($candidate->approved_at)
                                            <p><span class="font-medium">Date d'examen :</span> {{ $candidate->approved_at->format('d M, Y H:i') }}</p>
                                        @endif
                                        @if($candidate->approval_note)
                                            <div>
                                                <span class="font-medium">Note :</span>
                                                <p class="text-sm text-gray-600 mt-1">{{ $candidate->approval_note }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Colonne de droite -->
                        <div>
                            <!-- Photo du profil -->
                            <div class="mb-6">
                                <h4 class="font-semibold mb-3">Photo du profil</h4>
                                @if($candidate->photo_path)
                                    <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-full max-w-xs rounded-lg shadow-md">
                                @else
                                    <div class="w-full max-w-xs h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-500">Aucune photo téléchargée</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div>
                                <h4 class="font-semibold mb-3">Actions</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('candidate-manager.candidates.edit', $candidate) }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Modifier le profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton retour -->
                    <div class="mt-8">
                        <a href="{{ route('candidate-manager.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Retour aux candidats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
