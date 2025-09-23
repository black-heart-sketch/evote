@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Candidate Details') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ $candidate->name }}</h3>
                        <p class="text-sm text-gray-500">Detailed information about this candidate.</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <!-- Basic Information -->
                        <div>
                            <h4 class="font-semibold mb-3">Basic Information</h4>
                            <div class="space-y-2">
                                <p><strong>Name:</strong> {{ $candidate->name }}</p>
                                <p><strong>Position:</strong> {{ $candidate->position }}</p>
                                <p><strong>Party:</strong> {{ $candidate->party }}</p>
                                <p><strong>Constituency:</strong> {{ $candidate->constituency }}</p>
                                <p><strong>Slogan:</strong> {{ $candidate->slogan }}</p>
                                <p><strong>Created by:</strong> {{ $candidate->creator->name ?? 'Unknown' }}</p>
                                <p><strong>Candidate Manager:</strong> {{ $candidate->candidateManager->name ?? 'Not assigned' }}</p>
                                <p><strong>Created:</strong> {{ $candidate->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <!-- Campaign Information -->
                        <div>
                            <h4 class="font-semibold mb-3">Campaign Information</h4>
                            <div class="space-y-2">
                                <p><strong>Campaign Period:</strong>
                                    @if($candidate->start_date && $candidate->end_date)
                                        {{ $candidate->start_date->format('M d, Y') }} - {{ $candidate->end_date->format('M d, Y') }}
                                    @else
                                        Not specified
                                    @endif
                                </p>
                                <p><strong>Program:</strong> {{ $candidate->program ?: 'Not provided' }}</p>
                                <p><strong>Campaign Description:</strong> {{ $candidate->campaign_description ?: 'Not provided' }}</p>
                                @if($candidate->photo_path)
                                    <p><strong>Photo:</strong> <img src="{{ asset('storage/' . $candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-32 h-32 object-cover rounded"></p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Polls -->
                    @if($candidate->polls->count() > 0)
                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Associated Polls ({{ $candidate->polls->count() }})</h4>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach($candidate->polls as $poll)
                                    <div class="border border-gray-200 rounded p-3">
                                        <p class="font-medium">{{ $poll->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $poll->description }}</p>
                                        <p class="text-xs text-gray-400">{{ $poll->start_date->format('M d, Y') }} - {{ $poll->end_date->format('M d, Y') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Votes -->
                    @if($candidate->votes->count() > 0)
                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Vote History ({{ $candidate->votes->count() }} votes)</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voter</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poll</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($candidate->votes as $vote)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $vote->voter->name }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $vote->poll->title }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $vote->created_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('admin.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                            Back to Candidates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
