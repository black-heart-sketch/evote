@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Election Management') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">All Elections</h3>
                            <p class="text-sm text-gray-500">Manage elections, view status, and monitor voting activity.</p>
                        </div>
                        <a href="{{ route('officer.elections.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                            Create Election
                        </a>
                    </div>

                    <!-- Election Stats -->
                    <div class="grid gap-4 mb-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_elections'] }}</div>
                            <div class="text-sm text-blue-700">Total Elections</div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-green-600">{{ $stats['active_elections'] }}</div>
                            <div class="text-sm text-green-700">Active Elections</div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-yellow-600">{{ $stats['upcoming_elections'] }}</div>
                            <div class="text-sm text-yellow-700">Upcoming Elections</div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-gray-600">{{ $stats['ended_elections'] }}</div>
                            <div class="text-sm text-gray-700">Ended Elections</div>
                        </div>
                    </div>

                    @if($elections->count() > 0)
                        <div class="space-y-4">
                            @foreach($elections as $election)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold">{{ $election->title }}</h4>
                                                <span class="px-2 py-1 text-xs rounded-full font-medium
                                                    @if($election->isActive()) bg-green-100 text-green-800
                                                    @elseif($election->isUpcoming()) bg-yellow-100 text-yellow-800
                                                    @elseif($election->isEnded()) bg-gray-100 text-gray-800
                                                    @else bg-blue-100 text-blue-800
                                                    @endif">
                                                    @if($election->isActive()) Active
                                                    @elseif($election->isUpcoming()) Upcoming
                                                    @elseif($election->isEnded()) Ended
                                                    @else {{ ucfirst($election->status) }}
                                                    @endif
                                                </span>
                                                @if($election->max_votes_per_voter > 1)
                                                    <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded-full">
                                                        Multi-vote ({{ $election->max_votes_per_voter }})
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-sm text-gray-600 mb-2">{{ $election->description }}</p>

                                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 text-sm">
                                                <div>
                                                    <span class="font-medium">Duration:</span>
                                                    <div>{{ $election->start_date->format('M d, Y') }} - {{ $election->end_date->format('M d, Y') }}</div>
                                                </div>
                                                <div>
                                                    <span class="font-medium">Candidates:</span>
                                                    <div>{{ $election->candidates_count }}</div>
                                                </div>
                                                <div>
                                                    <span class="font-medium">Votes:</span>
                                                    <div>{{ $election->votes_count }}</div>
                                                </div>
                                                <div>
                                                    <span class="font-medium">Created:</span>
                                                    <div>{{ $election->created_at->format('M d, Y') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex flex-wrap gap-2 mt-4">
                                        <a href="{{ route('officer.elections.show', $election) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                            View Details
                                        </a>

                                        @if($election->isUpcoming() || $election->status === 'draft')
                                            <a href="{{ route('officer.elections.edit', $election) }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-xs rounded hover:bg-gray-700">
                                                Edit
                                            </a>
                                        @endif

                                        @if(!$election->isActive() && ($election->isUpcoming() || $election->status === 'draft'))
                                            <form method="POST" action="{{ route('officer.elections.activate', $election) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                                    Activate
                                                </button>
                                            </form>
                                        @endif

                                        @if($election->isActive())
                                            <form method="POST" action="{{ route('officer.elections.close', $election) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-xs rounded hover:bg-red-700" onclick="return confirm('Close this election?')">
                                                    Close Election
                                                </button>
                                            </form>
                                        @endif

                                        @if($election->isEnded())
                                            <a href="{{ route('officer.elections.results', $election) }}" class="inline-flex items-center px-3 py-2 bg-purple-600 text-white text-xs rounded hover:bg-purple-700">
                                                View Results
                                            </a>
                                        @endif

                                        @if(!$election->isEnded() && $election->status !== 'cancelled')
                                            <form method="POST" action="{{ route('officer.elections.deactivate', $election) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-yellow-600 text-white text-xs rounded hover:bg-yellow-700">
                                                    Deactivate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $elections->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 mb-4">No elections have been created yet.</p>
                            <a href="{{ route('officer.elections.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-emerald-700">
                                Create Your First Election
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
