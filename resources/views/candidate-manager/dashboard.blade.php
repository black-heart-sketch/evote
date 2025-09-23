@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Candidate Manager Dashboard') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Welcome, {{ Auth::user()->name }}!</h3>
                        <p class="text-sm text-gray-500">Manage your candidates and track their performance.</p>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid gap-4 mb-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_managed'] }}</div>
                            <div class="text-sm text-blue-700">Total Candidates</div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_approval'] }}</div>
                            <div class="text-sm text-yellow-700">Pending Approval</div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</div>
                            <div class="text-sm text-green-700">Approved</div>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-purple-600">{{ $stats['active_polls'] }}</div>
                            <div class="text-sm text-purple-700">Active Polls</div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="grid gap-4 mb-8 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('candidate-manager.candidates.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                            <div class="font-medium text-blue-700">Manage Candidates</div>
                            <div class="text-sm text-blue-600">View and update linked candidates</div>
                        </a>
                        <a href="{{ route('candidate-manager.polls.index') }}" class="block p-4 bg-purple-50 border border-purple-200 rounded hover:bg-purple-100">
                            <div class="font-medium text-purple-700">View Polls</div>
                            <div class="text-sm text-purple-600">See polls featuring your candidates</div>
                        </a>
                    </div>

                    @if($managedCandidates->count() === 0)
                        <div class="mb-8 p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded">
                            You are not linked to any candidate yet. Please contact an Admin or Election Officer to be linked to a candidate before you can manage profiles.
                        </div>
                    @endif

                    <!-- Managed Candidates -->
                    <div class="mb-8">
                        <h4 class="font-semibold mb-4">Your Candidates</h4>
                        @if($managedCandidates->count() > 0)
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($managedCandidates as $candidate)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-start space-x-3">
                                            @if($candidate->photo_path)
                                                <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-12 h-12 rounded-full object-cover">
                                            @else
                                                <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center">
                                                    <span class="text-gray-600 font-medium">{{ substr($candidate->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                <h5 class="font-medium text-gray-900 truncate">{{ $candidate->name }}</h5>
                                                <p class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                                                <div class="flex items-center mt-1">
                                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                                        @if($candidate->approval_status === 'approved') bg-green-100 text-green-800
                                                        @elseif($candidate->approval_status === 'pending') bg-yellow-100 text-yellow-800
                                                        @elseif($candidate->approval_status === 'rejected') bg-red-100 text-red-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ ucfirst($candidate->approval_status) }}
                                                    </span>
                                                    @if($candidate->polls->count() > 0)
                                                        <span class="ml-2 text-xs text-gray-500">{{ $candidate->polls->count() }} polls</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex space-x-2">
                                            <a href="{{ route('candidate-manager.candidates.show', $candidate) }}" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">
                                                View
                                            </a>
                                            <a href="{{ route('candidate-manager.candidates.edit', $candidate) }}" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                                Edit
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500 mb-4">You haven't created any candidates yet.</p>
                                <a href="{{ route('candidate-manager.candidates.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-emerald-700">
                                    Create Your First Candidate
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Recent Polls -->
                    @if($recent_polls->count() > 0)
                        <div>
                            <h4 class="font-semibold mb-4">Recent Polls with Your Candidates</h4>
                            <div class="space-y-3">
                                @foreach($recent_polls as $poll)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h5 class="font-medium">{{ $poll->title }}</h5>
                                                <p class="text-sm text-gray-500">{{ $poll->description }}</p>
                                                <p class="text-xs text-gray-400">{{ $poll->start_date->format('M d, Y') }} - {{ $poll->end_date->format('M d, Y') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium text-gray-900">{{ $poll->candidates_count }} candidates</span>
                                                <p class="text-xs text-gray-500">{{ $poll->votes_count }} votes</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
