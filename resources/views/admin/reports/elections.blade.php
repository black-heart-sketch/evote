@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Rapports des élections') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Rapport d’élection</h3>
                        <p class="text-sm text-gray-500">Voir les statistiques des scrutins et la participation des candidats.</p>
                    </div>

                    <!-- Export Button -->
                    <div class="mb-6">
                        <a href="{{ route('admin.reports.elections', ['export' => 'csv']) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-800 focus:ring-2 focus:ring-green-200 active:bg-green-600 transition ease-in-out duration-150">
                            Exporter CSV
                        </a>
                    </div>

                    <!-- Results -->
                    @if($polls->count() > 0)
                        <div class="space-y-6">
                            @foreach($polls as $poll)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-lg font-semibold">{{ $poll->title }}</h4>
                                            <p class="text-sm text-gray-600">{{ $poll->description }}</p>
                                            <p class="text-xs text-gray-500">Créé par : {{ $poll->creator->name ?? 'Inconnu' }} le {{ $poll->created_at->format('d M Y') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-emerald-600">{{ $poll->votes_count }}</div>
                                            <div class="text-sm text-gray-500">Total des votes</div>
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <strong>Durée :</strong> {{ $poll->start_date->format('d M Y') }} - {{ $poll->end_date->format('d M Y') }}
                                        </div>
                                        <div>
                                            <strong>Candidats :</strong> {{ $poll->candidates->count() }}
                                        </div>
                                    </div>

                                    @if($poll->candidates->count() > 0)
                                        <div class="mt-4">
                                            <h5 class="font-medium mb-2">Candidats participants :</h5>
                                            <div class="grid gap-2 sm:grid-cols-2">
                                                @foreach($poll->candidates as $candidate)
                                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                                        <span>{{ $candidate->name }}</span>
                                                        <span class="text-sm text-gray-500">{{ $candidate->votes->where('poll_id', $poll->id)->count() }} votes</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 text-sm text-gray-500">
                            Affichage de {{ $polls->count() }} scrutins
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500">Aucun scrutin trouvé.</p>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                            Retour aux rapports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
