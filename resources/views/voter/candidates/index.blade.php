@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Browse Candidates') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <x-input-label for="q" :value="__('Search')" />
                            <x-text-input id="q" name="q" type="text" class="mt-1 block w-full" value="{{ request('q') }}" placeholder="Name, party, position, constituency" />
                        </div>
                        <div>
                            <x-input-label for="party" :value="__('Party')" />
                            <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" value="{{ request('party') }}" />
                        </div>
                        <div>
                            <x-input-label for="position" :value="__('Position')" />
                            <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" value="{{ request('position') }}" />
                        </div>
                        <div>
                            <x-input-label for="constituency" :value="__('Constituency')" />
                            <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" value="{{ request('constituency') }}" />
                        </div>
                        <div class="sm:col-span-2 lg:col-span-4 flex gap-2">
                            <x-primary-button>Filter</x-primary-button>
                            <a href="{{ route('voter.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-400">Reset</a>
                        </div>
                    </form>

                    @if($candidates->count() > 0)
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($candidates as $candidate)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-start gap-3">
                                        @if($candidate->photo_path)
                                            <img src="{{ Storage::url($candidate->photo_path) }}" class="w-12 h-12 rounded-full object-cover" alt="{{ $candidate->name }}">
                                        @else
                                            <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center">
                                                <span class="text-gray-600 font-medium">{{ substr($candidate->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium truncate">{{ $candidate->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $candidate->party }} - {{ $candidate->constituency }}</p>
                                            @if($candidate->slogan)
                                                <p class="text-xs text-gray-500 mt-1 italic">“{{ $candidate->slogan }}”</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $candidates->links() }}</div>
                    @else
                        <div class="text-center py-12 text-gray-500">No candidates matched your filters.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
