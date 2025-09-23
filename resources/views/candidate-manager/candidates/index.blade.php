@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('My Candidates') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">Manage Your Candidates</h3>
                            <p class="text-sm text-gray-500">View, edit, and track your candidate profiles.</p>
                        </div>
                        <a href="{{ route('candidate-manager.candidates.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                            Create New Candidate
                        </a>
                    </div>

                    @if($candidates->count() > 0)
                        <div class="space-y-4">
                            @foreach($candidates as $candidate)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex items-start space-x-4">
                                        @if($candidate->photo_path)
                                            <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-16 h-16 rounded-full object-cover">
                                        @else
                                            <div class="w-16 h-16 rounded-full bg-gray-300 flex items-center justify-center">
                                                <span class="text-gray-600 font-medium text-lg">{{ substr($candidate->name, 0, 1) }}</span>
                                            </div>
                                        @endif

                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold">{{ $candidate->name }}</h4>
                                                <span class="px-2 py-1 text-xs rounded-full font-medium
                                                    @if($candidate->approval_status === 'approved') bg-green-100 text-green-800
                                                    @elseif($candidate->approval_status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($candidate->approval_status === 'rejected') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ ucfirst($candidate->approval_status) }}
                                                </span>
                                            </div>

                                            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4 text-sm text-gray-600 mb-3">
                                                <div>
                                                    <strong>Position:</strong> {{ $candidate->position }}
                                                </div>
                                                <div>
                                                    <strong>Party:</strong> {{ $candidate->party }}
                                                </div>
                                                <div>
                                                    <strong>Constituency:</strong> {{ $candidate->constituency }}
                                                </div>
                                                <div>
                                                    <strong>Polls:</strong> {{ $candidate->polls->count() }}
                                                </div>
                                            </div>

                                            @if($candidate->slogan)
                                                <p class="text-sm text-gray-500 mb-2"><strong>Slogan:</strong> "{{ $candidate->slogan }}"</p>
                                            @endif

                                            @if($candidate->campaign_description)
                                                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($candidate->campaign_description, 150) }}</p>
                                            @endif

                                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                                <span>Created: {{ $candidate->created_at->format('M d, Y') }}</span>
                                                @if($candidate->approval_status === 'rejected' && $candidate->approval_note)
                                                    <span class="text-red-600">• Rejected: {{ Str::limit($candidate->approval_note, 50) }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <a href="{{ route('candidate-manager.candidates.show', $candidate) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                                View Details
                                            </a>
                                            <a href="{{ route('candidate-manager.candidates.edit', $candidate) }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-xs rounded hover:bg-gray-700">
                                                Edit
                                            </a>
                                            @if($candidate->approval_status !== 'approved')
                                                <form method="POST" action="{{ route('candidate-manager.candidates.destroy', $candidate) }}" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-xs rounded hover:bg-red-700" onclick="return confirm('Delete this candidate?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $candidates->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 mb-4">You haven't created any candidates yet.</p>
                            <a href="{{ route('candidate-manager.candidates.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-emerald-700">
                                Create Your First Candidate
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
