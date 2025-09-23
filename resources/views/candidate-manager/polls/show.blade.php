@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Détails du Sondage') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ $poll->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $poll->description }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $poll->start_date->format('d M, Y') }} – {{ $poll->end_date->format('d M, Y') }}</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-3">
                        <!-- Gauche : Candidats gérés dans ce sondage -->
                        <div class="lg:col-span-2">
                            <h4 class="font-semibold mb-3">Vos candidats dans ce sondage ({{ $managedCandidates->count() }})</h4>
                            @if($managedCandidates->count() > 0)
                                <div class="space-y-3">
                                    @foreach($managedCandidates as $candidate)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-start gap-3">
                                                @if($candidate->photo_path)
                                                    <img src="{{ Storage::url($candidate->photo_path) }}" class="w-12 h-12 rounded-full object-cover" alt="{{ $candidate->name }}">
                                                @else
                                                    <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center">
                                                        <span class="text-gray-600 font-medium">{{ substr($candidate->name, 0, 1) }}</span>
                                                    </div>
                                                @endif
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2">
                                                        <h5 class="font-medium truncate">{{ $candidate->name }}</h5>
                                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">{{ $candidate->party }}</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">{{ $candidate->constituency }}</p>
                                                    <div class="mt-2 text-sm">
                                                        <span class="font-medium">Votes dans ce sondage :</span>
                                                        {{ $candidate->votes->where('poll_id', $poll->id)->count() }}
                                                    </div>
                                                </div>
                                                <div class="shrink-0">
                                                    <a href="{{ route('candidate-manager.candidates.show', $candidate) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Voir</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500">Aucun de vos candidats n’est attaché à ce sondage.</p>
                            @endif
                        </div>

                        <!-- Droite : Statistiques du sondage -->
                        <div>
                            <h4 class="font-semibold mb-3">Statistiques du sondage</h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="font-medium">Nombre total de candidats :</span> {{ $poll->candidates->count() }}</p>
                                <p><span class="font-medium">Nombre total de votes :</span> {{ $poll->votes->count() }}</p>
                                <p><span class="font-medium">Vos candidats :</span> {{ $managedCandidates->count() }}</p>
                                <p><span class="font-medium">Votes de vos candidats :</span>
                                    {{ $poll->votes->whereIn('candidate_id', $managedCandidates->pluck('id'))->count() }}
                                </p>
                            </div>

                            <div class="mt-6">
                                <a href="{{ route('candidate-manager.polls.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                    Retour aux sondages
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
