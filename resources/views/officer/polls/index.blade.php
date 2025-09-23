@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Poll Management') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">All Polls</h3>
                            <p class="text-sm text-gray-500">Manage election polls and candidate assignments.</p>
                        </div>
                        <a href="{{ route('officer.polls.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                            Create Poll
                        </a>
                    </div>

                    @if($polls->count() > 0)
                        <div class="space-y-4">
                            @foreach($polls as $poll)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="text-lg font-semibold">{{ $poll->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ $poll->description }}</p>
                                            <div class="mt-2 space-y-1 text-sm text-gray-500">
                                                <p><strong>Duration:</strong> {{ $poll->start_date->format('M d, Y') }} - {{ $poll->end_date->format('M d, Y') }}</p>
                                                <p><strong>Candidates:</strong> {{ $poll->candidates->count() }} | <strong>Votes:</strong> {{ $poll->votes_count }}</p>
                                                <p><strong>Created by:</strong> {{ $poll->creator->name ?? 'Unknown' }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-4 space-x-2">
                                            <a href="{{ route('officer.polls.show', $poll) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-blue-700">
                                                View
                                            </a>
                                            <a href="{{ route('officer.polls.edit', $poll) }}" class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-gray-700">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('officer.polls.destroy', $poll) }}" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-red-700" onclick="return confirm('Are you sure you want to delete this poll?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $polls->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500">No polls have been created yet.</p>
                            <a href="{{ route('officer.polls.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-emerald-700">
                                Create Your First Poll
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
