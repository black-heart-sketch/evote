@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Candidate Details') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-medium text-emerald-700">{{ $candidate->name }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($candidate->approval_status === 'approved') bg-green-100 text-green-800
                                @elseif($candidate->approval_status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($candidate->approval_status === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($candidate->approval_status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-3">
                        <!-- Left Column -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Basic Information -->
                            <div>
                                <h4 class="font-semibold mb-3">Basic Information</h4>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <span class="font-medium">Position:</span>
                                        <p>{{ $candidate->position }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Party:</span>
                                        <p>{{ $candidate->party }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Constituency:</span>
                                        <p>{{ $candidate->constituency }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Created:</span>
                                        <p>{{ $candidate->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    @if($candidate->start_date)
                                        <div>
                                            <span class="font-medium">Campaign Start:</span>
                                            <p>{{ $candidate->start_date->format('M d, Y') }}</p>
                                        </div>
                                    @endif
                                    @if($candidate->end_date)
                                        <div>
                                            <span class="font-medium">Campaign End:</span>
                                            <p>{{ $candidate->end_date->format('M d, Y') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Campaign Information -->
                            @if($candidate->slogan || $candidate->program || $candidate->campaign_description)
                                <div>
                                    <h4 class="font-semibold mb-3">Campaign Information</h4>
                                    <div class="space-y-3">
                                        @if($candidate->slogan)
                                            <div>
                                                <span class="font-medium">Slogan:</span>
                                                <p class="italic">"{{ $candidate->slogan }}"</p>
                                            </div>
                                        @endif
                                        @if($candidate->program)
                                            <div>
                                                <span class="font-medium">Political Program:</span>
                                                <p>{{ $candidate->program }}</p>
                                            </div>
                                        @endif
                                        @if($candidate->campaign_description)
                                            <div>
                                                <span class="font-medium">Campaign Description:</span>
                                                <p>{{ $candidate->campaign_description }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Associated Polls -->
                            @if($candidate->polls->count() > 0)
                                <div>
                                    <h4 class="font-semibold mb-3">Associated Polls ({{ $candidate->polls->count() }})</h4>
                                    <div class="space-y-3">
                                        @foreach($candidate->polls as $poll)
                                            <div class="border border-gray-200 rounded p-3">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h5 class="font-medium">{{ $poll->title }}</h5>
                                                        <p class="text-sm text-gray-600">{{ $poll->description }}</p>
                                                        <p class="text-xs text-gray-500">{{ $poll->start_date->format('M d, Y') }} - {{ $poll->end_date->format('M d, Y') }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="text-sm font-medium">{{ $poll->votes_count }} votes</span>
                                                        <p class="text-xs text-gray-500">{{ $poll->candidates_count }} candidates</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Approval Information -->
                            @if($candidate->approval_status !== 'pending')
                                <div>
                                    <h4 class="font-semibold mb-3">Approval Information</h4>
                                    <div class="space-y-2">
                                        <p><span class="font-medium">Status:</span> {{ ucfirst($candidate->approval_status) }}</p>
                                        @if($candidate->approver)
                                            <p><span class="font-medium">Reviewed by:</span> {{ $candidate->approver->name }}</p>
                                        @endif
                                        @if($candidate->approved_at)
                                            <p><span class="font-medium">Reviewed on:</span> {{ $candidate->approved_at->format('M d, Y H:i') }}</p>
                                        @endif
                                        @if($candidate->approval_note)
                                            <div>
                                                <span class="font-medium">Note:</span>
                                                <p class="text-sm text-gray-600 mt-1">{{ $candidate->approval_note }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Right Column -->
                        <div>
                            <!-- Profile Photo -->
                            <div class="mb-6">
                                <h4 class="font-semibold mb-3">Profile Photo</h4>
                                @if($candidate->photo_path)
                                    <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-full max-w-xs rounded-lg shadow-md">
                                @else
                                    <div class="w-full max-w-xs h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-500">No photo uploaded</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div>
                                <h4 class="font-semibold mb-3">Actions</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('candidate-manager.candidates.edit', $candidate) }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Edit Profile
                                    </a>
                                    @if($candidate->approval_status !== 'approved')
                                        <form method="POST" action="{{ route('candidate-manager.candidates.destroy', $candidate) }}" class="inline-block w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700" onclick="return confirm('Delete this candidate?')">
                                                Delete Candidate
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('candidate-manager.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Back to Candidates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
