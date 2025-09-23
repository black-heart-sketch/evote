@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Poll Details') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ $poll->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $poll->description }}</p>
                    </div>

                    <!-- Poll Information -->
                    <div class="grid gap-6 md:grid-cols-2 mb-8">
                        <div>
                            <h4 class="font-semibold mb-3">Poll Information</h4>
                            <div class="space-y-2 text-sm">
                                <p><strong>Title:</strong> {{ $poll->title }}</p>
                                <p><strong>Description:</strong> {{ $poll->description }}</p>
                                <p><strong>Duration:</strong> {{ $poll->start_date->format('M d, Y') }} - {{ $poll->end_date->format('M d, Y') }}</p>
                                <p><strong>Created by:</strong> {{ $poll->creator->name ?? 'Unknown' }}</p>
                                <p><strong>Total Votes:</strong> {{ $poll->votes_count }}</p>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold mb-3">Actions</h4>
                            <div class="space-y-2">
                                <a href="{{ route('officer.polls.edit', $poll) }}" class="block w-full text-left px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                                    Edit Poll
                                </a>
                                <form method="POST" action="{{ route('officer.polls.destroy', $poll) }}" class="inline-block w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200" onclick="return confirm('Are you sure you want to delete this poll?')">
                                        Delete Poll
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned Candidates -->
                    <div class="mb-8">
                        <h4 class="font-semibold mb-3">Assigned Candidates ({{ $poll->candidates->count() }})</h4>
                        @if($poll->candidates->count() > 0)
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($poll->candidates as $candidate)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h5 class="font-medium">{{ $candidate->name }}</h5>
                                                <p class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                                                <p class="text-xs text-gray-400">{{ $candidate->votes->where('poll_id', $poll->id)->count() }} votes</p>
                                            </div>
                                            <form method="POST" action="{{ route('officer.polls.remove-candidate', $poll) }}" class="ml-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Remove {{ $candidate->name }} from this poll?')">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No candidates assigned to this poll.</p>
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
                                            <form method="POST" action="{{ route('officer.polls.add-candidate', $poll) }}" class="ml-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                                                <button type="submit" class="text-green-600 hover:text-green-800 text-sm">
                                                    Add
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('officer.polls.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Back to Polls
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
