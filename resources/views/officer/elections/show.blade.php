@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Election Details') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-medium text-emerald-700">{{ $election->title }}</h3>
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
                        <p class="text-sm text-gray-600">{{ $election->description }}</p>
                    </div>

                    <!-- Election Information -->
                    <div class="grid gap-6 md:grid-cols-2 mb-8">
                        <div>
                            <h4 class="font-semibold mb-3">Election Information</h4>
                            <div class="space-y-2 text-sm">
                                <p><strong>Title:</strong> {{ $election->title }}</p>
                                <p><strong>Description:</strong> {{ $election->description }}</p>
                                <p><strong>Duration:</strong> {{ $election->start_date->format('M d, Y') }} - {{ $election->end_date->format('M d, Y') }}</p>
                                <p><strong>Status:</strong> {{ ucfirst($election->status) }}</p>
                                <p><strong>Active:</strong> {{ $election->is_active ? 'Yes' : 'No' }}</p>
                                <p><strong>Max Votes Per Voter:</strong> {{ $election->max_votes_per_voter ?? 1 }}</p>
                                <p><strong>Created by:</strong> {{ $election->creator->name ?? 'Unknown' }}</p>
                                <p><strong>Total Votes:</strong> {{ $election->votes_count }}</p>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold mb-3">Actions</h4>
                            <div class="space-y-2">
                                @if($election->isUpcoming() || $election->status === 'draft')
                                    <a href="{{ route('officer.elections.edit', $election) }}" class="block w-full text-left px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                                        Edit Election
                                    </a>
                                @endif

                                @if(!$election->isActive() && ($election->isUpcoming() || $election->status === 'draft'))
                                    <form method="POST" action="{{ route('officer.elections.activate', $election) }}" class="inline-block w-full">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full text-left px-4 py-2 bg-green-100 text-green-700 rounded hover:bg-green-200">
                                            Activate Election
                                        </button>
                                    </form>
                                @endif

                                @if($election->isActive())
                                    <form method="POST" action="{{ route('officer.elections.close', $election) }}" class="inline-block w-full">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full text-left px-4 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200" onclick="return confirm('Close this election?')">
                                            Close Election
                                        </button>
                                    </form>
                                @endif

                                @if($election->isEnded())
                                    <a href="{{ route('officer.elections.results', $election) }}" class="block w-full text-left px-4 py-2 bg-purple-100 text-purple-700 rounded hover:bg-purple-200">
                                        View Results
                                    </a>
                                @endif

                                @if(!$election->isEnded() && $election->status !== 'cancelled')
                                    <form method="POST" action="{{ route('officer.elections.deactivate', $election) }}" class="inline-block w-full">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full text-left px-4 py-2 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">
                                            Deactivate Election
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Current Candidates -->
                    <div class="mb-8">
                        <h4 class="font-semibold mb-3">Current Candidates ({{ $election->candidates->count() }})</h4>
                        @if($election->candidates->count() > 0)
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($election->candidates as $candidate)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h5 class="font-medium">{{ $candidate->name }}</h5>
                                                <p class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                                                <p class="text-xs text-gray-400">{{ $candidate->votes->where('poll_id', $election->id)->count() }} votes</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No candidates assigned to this election.</p>
                        @endif
                    </div>

                    <!-- Available Candidates -->
                    @if($availableCandidates->count() > 0)
                        <div>
                            <h4 class="font-semibold mb-3">Available Candidates ({{ $availableCandidates->count() }})</h4>
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($availableCandidates as $candidate)
                                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h5 class="font-medium">{{ $candidate->name }}</h5>
                                                <p class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('officer.elections.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Back to Elections
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
