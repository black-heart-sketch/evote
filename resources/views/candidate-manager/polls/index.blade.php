@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Sondages avec mes candidats') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">Sondages</h3>
                            <p class="text-sm text-gray-500">Ces sondages incluent un ou plusieurs de vos candidats gérés.</p>
                        </div>
                        <a href="{{ route('candidate-manager.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Retour au tableau de bord
                        </a>
                    </div>

                    @if($polls->count() > 0)
                        <div class="space-y-4">
                            @foreach($polls as $poll)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-lg font-semibold truncate">{{ $poll->title }}</h4>
                                            <p class="text-sm text-gray-600 mb-1 truncate">{{ $poll->description }}</p>
                                            <div class="text-xs text-gray-500">{{ $poll->start_date->format('d M, Y') }} – {{ $poll->end_date->format('d M, Y') }}</div>

                                            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                                <span class="px-2 py-1 rounded bg-gray-100 text-gray-700">Candidats : {{ $poll->candidates->where('candidate_manager_id', auth()->id())->count() }}</span>
                                                <span class="px-2 py-1 rounded bg-blue-100 text-blue-700">Votes : {{ $poll->votes_count }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4 shrink-0">
                                            <a href="{{ route('candidate-manager.polls.show', $poll) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                                Voir les détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $polls->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500">Aucun sondage trouvé pour vos candidats pour le moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
