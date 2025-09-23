@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Vote in Poll') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('status'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ $poll->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $poll->description }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $poll->start_date->format('M d, Y') }} – {{ $poll->end_date->format('M d, Y') }}</p>
                    </div>

                    <div class="mb-4">
                        <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">Candidates: {{ $poll->candidates->count() }}</span>
                        <span class="ml-2 px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">Max votes per voter: {{ $poll->max_votes_per_voter ?? 1 }}</span>
                    </div>

                    @if(!$poll->isOngoing())
                        <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded">This poll is not open for voting.</div>
                    @else
                        @if($hasVoted && ($poll->max_votes_per_voter ?? 1) <= 1)
                            <div class="p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded">You have already voted in this poll.</div>
                        @endif

                        @if($canVote)
                            <form method="POST" action="{{ route('voter.polls.vote', $poll) }}" class="space-y-4 mt-4">
                                @csrf
                                <div>
                                    <x-input-label for="candidate_id" :value="__('Select Candidate')" />
                                    <select id="candidate_id" name="candidate_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">-- choose a candidate --</option>
                                        @foreach($poll->candidates as $candidate)
                                            <option value="{{ $candidate->id }}">{{ $candidate->name }} ({{ $candidate->party }})</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('candidate_id')" class="mt-2" />
                                </div>

                                <x-primary-button>Cast Vote</x-primary-button>
                            </form>
                        @endif
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('voter.polls.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-400">Back to Active Polls</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
