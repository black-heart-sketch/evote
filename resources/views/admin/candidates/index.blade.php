@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Candidate Management') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-emerald-700">All Candidates</h3>
                            <p class="text-sm text-gray-500">Manage and view candidate profiles and statistics.</p>
                        </div>
                        <a href="{{ route('admin.candidates.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:border-emerald-800 focus:ring-2 focus:ring-emerald-200 active:bg-emerald-600 transition ease-in-out duration-150">
                            Create Candidate
                        </a>
                    </div>

                    <!-- Search and Filters -->
                    <form method="GET" action="{{ route('admin.candidates.index') }}" class="mb-6">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <x-input-label for="q" :value="__('Search')" />
                                <x-text-input id="q" name="q" type="text" class="mt-1 block w-full" :value="request('q')" placeholder="Search by name, party, or constituency" />
                            </div>
                            <div>
                                <x-input-label for="party" :value="__('Party')" />
                                <select id="party" name="party" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">All Parties</option>
                                    @foreach($parties as $party)
                                        <option value="{{ $party }}" {{ request('party') === $party ? 'selected' : '' }}>{{ $party }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="constituency" :value="__('Constituency')" />
                                <select id="constituency" name="constituency" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">All Constituencies</option>
                                    @foreach($constituencies as $constituency)
                                        <option value="{{ $constituency }}" {{ request('constituency') === $constituency ? 'selected' : '' }}>{{ $constituency }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end">
                                <x-primary-button type="submit">Filter</x-primary-button>
                                <a href="{{ route('admin.candidates.index') }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Candidates List -->
                    @if($candidates->count() > 0)
                        <div class="space-y-4">
                            @foreach($candidates as $candidate)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="text-lg font-semibold">{{ $candidate->name }}</h4>
                                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                                <p><strong>Position:</strong> {{ $candidate->position }}</p>
                                                <p><strong>Party:</strong> {{ $candidate->party }}</p>
                                                <p><strong>Constituency:</strong> {{ $candidate->constituency }}</p>
                                                <p><strong>Created by:</strong> {{ $candidate->creator->name ?? 'Unknown' }}</p>
                                                <p><strong>Polls:</strong> {{ $candidate->polls->count() }} | <strong>Votes:</strong> {{ $candidate->votes->count() }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <a href="{{ route('admin.candidates.show', $candidate) }}" class="text-emerald-600 hover:text-emerald-800">View Details</a>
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
                            <p class="text-gray-500">No candidates found matching your criteria.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
