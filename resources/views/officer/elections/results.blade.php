@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Election Results') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-medium text-emerald-700">{{ $election->title }}</h3>
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">
                                Final Results
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $election->description }}</p>
                    </div>

                    <!-- Election Summary -->
                    <div class="grid gap-4 mb-8 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="text-lg font-bold text-blue-600">{{ $totalVotes }}</div>
                            <div class="text-sm text-blue-700">Total Votes Cast</div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="text-lg font-bold text-green-600">{{ $election->candidates->count() }}</div>
                            <div class="text-sm text-green-700">Candidates</div>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="text-lg font-bold text-purple-600">{{ $election->start_date->format('M d, Y') }}</div>
                            <div class="text-sm text-purple-700">Started</div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-lg font-bold text-gray-600">{{ $election->end_date->format('M d, Y') }}</div>
                            <div class="text-sm text-gray-700">Ended</div>
                        </div>
                    </div>

                    <!-- Winner Announcement -->
                    @if($winner)
                        <div class="mb-8 p-6 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-2xl">🏆</span>
                                <h4 class="text-xl font-bold text-yellow-800">Winner</h4>
                            </div>
                            <div class="ml-8">
                                <p class="text-lg font-semibold">{{ $winner->name }}</p>
                                <p class="text-sm text-yellow-700">{{ $winner->party }} - {{ $winner->constituency }}</p>
                                <p class="text-sm text-yellow-600">{{ $winner->votes_count }} votes ({{ number_format(($winner->votes_count / $totalVotes) * 100, 1) }}%)</p>
                            </div>
                        </div>
                    @endif

                    <!-- Results Table -->
                    <div class="mb-8">
                        <h4 class="font-semibold mb-4">Complete Results</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidate</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Party</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Votes</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($results as $index => $candidate)
                                        <tr class="{{ $index === 0 ? 'bg-yellow-50' : '' }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-sm font-medium {{ $index === 0 ? 'text-yellow-800' : 'text-gray-900' }}">
                                                    {{ $index + 1 }}{{ $index === 0 ? ' 🥇' : '' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $candidate->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $candidate->party }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $candidate->votes_count }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">
                                                    {{ $totalVotes > 0 ? number_format(($candidate->votes_count / $totalVotes) * 100, 1) : '0.0' }}%
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Back Buttons -->
                    <div class="flex gap-3">
                        <a href="{{ route('officer.elections.show', $election) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-blue-700">
                            Back to Election
                        </a>
                        <a href="{{ route('officer.elections.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            All Elections
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
