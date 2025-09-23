@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Election Officer Dashboard') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Quick Stats -->
            <div class="grid gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-2xl font-bold text-emerald-600">{{ $stats['total_candidates'] }}</div>
                        <div class="text-sm text-gray-500">Total Candidates</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_candidates'] }}</div>
                        <div class="text-sm text-gray-500">Pending Approval</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-2xl font-bold text-green-600">{{ $stats['approved_candidates'] }}</div>
                        <div class="text-sm text-gray-500">Approved</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-2xl font-bold text-blue-600">{{ $stats['total_polls'] }}</div>
                        <div class="text-sm text-gray-500">Total Polls</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mb-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-emerald-700 mb-4">Quick Actions</h3>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('officer.candidates.pending') }}" class="block p-4 bg-yellow-50 border border-yellow-200 rounded hover:bg-yellow-100">
                            <div class="font-medium text-yellow-700">Review Pending Candidates</div>
                            <div class="text-sm text-yellow-600">Approve or reject candidate applications</div>
                        </a>
                        <a href="{{ route('officer.polls.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                            <div class="font-medium text-blue-700">Poll Management</div>
                            <div class="text-sm text-blue-600">Create and manage election polls</div>
                        </a>
                        <a href="{{ route('officer.elections.index') }}" class="block p-4 bg-emerald-50 border border-emerald-200 rounded hover:bg-emerald-100">
                            <div class="font-medium text-emerald-700">Election Management</div>
                            <div class="text-sm text-emerald-600">Create and manage elections with candidates</div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Recent Candidates -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-emerald-700 mb-4">Recent Candidates</h3>
                        @if($recent_candidates->count() > 0)
                            <div class="space-y-3">
                                @foreach($recent_candidates as $candidate)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                        <div>
                                            <div class="font-medium">{{ $candidate->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->position }}</div>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full {{ $candidate->approval_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($candidate->approval_status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($candidate->approval_status ?? 'pending') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No recent candidates.</p>
                        @endif
                    </div>
                </div>

                <!-- Recent Polls -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-emerald-700 mb-4">Recent Polls</h3>
                        @if($recent_polls->count() > 0)
                            <div class="space-y-3">
                                @foreach($recent_polls as $poll)
                                    <div class="p-3 bg-gray-50 rounded">
                                        <div class="font-medium">{{ $poll->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $poll->description }}</div>
                                        <div class="text-xs text-gray-400">{{ $poll->votes_count }} votes</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No recent polls.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
