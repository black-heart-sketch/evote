@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Pending Candidates') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">Candidates Awaiting Approval</h3>
                            <p class="text-sm text-gray-500">Review and approve or reject candidate applications.</p>
                        </div>
                        <a href="{{ route('officer.analytics') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Back to Analytics
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($candidates->count() > 0)
                        <div class="space-y-6">
                            @foreach($candidates as $candidate)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-1">
                                            <h4 class="text-lg font-semibold">{{ $candidate->name }}</h4>
                                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                                <p><strong>Position:</strong> {{ $candidate->position }}</p>
                                                <p><strong>Party:</strong> {{ $candidate->party }}</p>
                                                <p><strong>Constituency:</strong> {{ $candidate->constituency }}</p>
                                                <p><strong>Submitted by:</strong> {{ $candidate->creator->name ?? 'Unknown' }}</p>
                                                <p><strong>Submitted:</strong> {{ $candidate->created_at->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <h5 class="font-medium mb-2">Campaign Information</h5>
                                        <div class="bg-gray-50 p-4 rounded">
                                            <p><strong>Slogan:</strong> {{ $candidate->slogan }}</p>
                                            <p><strong>Program:</strong> {{ $candidate->program }}</p>
                                            <p><strong>Description:</strong> {{ $candidate->campaign_description }}</p>
                                        </div>
                                    </div>

                                    <!-- Approval Forms -->
                                    <div class="mt-6 border-t pt-4">
                                        <!-- Approve Form -->
                                        <form method="POST" action="{{ route('officer.candidates.approve', $candidate) }}" class="mb-4">
                                            @csrf
                                            @method('PATCH')

                                            <div class="mb-3">
                                                <label for="approval_note_{{ $candidate->id }}" class="block text-sm font-medium text-gray-700">Approval Note (Optional)</label>
                                                <textarea id="approval_note_{{ $candidate->id }}" name="approval_note" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Optional note..."></textarea>
                                            </div>

                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                                Approve Candidate
                                            </button>
                                        </form>

                                        <!-- Reject Form -->
                                        <form method="POST" action="{{ route('officer.candidates.reject', $candidate) }}">
                                            @csrf
                                            @method('PATCH')

                                            <div class="mb-3">
                                                <label for="reject_note_{{ $candidate->id }}" class="block text-sm font-medium text-gray-700">Rejection Reason (Required)</label>
                                                <textarea id="reject_note_{{ $candidate->id }}" name="approval_note" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Reason for rejection..." required></textarea>
                                            </div>

                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                                Reject Candidate
                                            </button>
                                        </form>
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
                            <p class="text-gray-500">No candidates are currently pending approval.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
