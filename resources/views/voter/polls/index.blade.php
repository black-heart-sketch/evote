@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Scrutins actifs
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-sm text-gray-500 mb-4">Ces scrutins sont actuellement ouverts au vote.</p>

                    @if($polls->count() > 0)
                        <div class="space-y-4">
                            @foreach($polls as $poll)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-lg font-semibold truncate">{{ $poll->title }}</h4>
                                            <p class="text-sm text-gray-600 truncate">{{ $poll->description }}</p>
                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ $poll->start_date->format('M d, Y') }} – {{ $poll->end_date->format('M d, Y') }}
                                            </div>
                                            <div class="mt-2 text-xs">
                                                <span class="px-2 py-1 rounded bg-gray-100 text-gray-700">Candidats : {{ $poll->candidates->count() }}</span>
                                                <span class="px-2 py-1 rounded bg-blue-100 text-blue-700">Votes : {{ $poll->votes_count }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4 shrink-0">
                                            <a href="{{ route('voter.polls.show', $poll) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">
                                                Voter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $polls->links() }}</div>
                    @else
                        <div class="text-center py-12 text-gray-500">Aucun scrutin actif n’est disponible pour le moment.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
