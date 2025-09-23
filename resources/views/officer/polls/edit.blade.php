@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Edit Poll') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Edit Poll</h3>
                        <p class="text-sm text-gray-500">Update poll details and candidate assignments.</p>
                    </div>

                    <form method="POST" action="{{ route('officer.polls.update', $poll) }}">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">
                            <!-- Poll Details -->
                            <div class="grid gap-6 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <x-input-label for="title" :value="__('Poll Title')" />
                                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $poll->title)" required />
                                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4" required>{{ old('description', $poll->description) }}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="start_date" :value="__('Start Date')" />
                                    <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', $poll->start_date->format('Y-m-d'))" required />
                                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="end_date" :value="__('End Date')" />
                                    <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', $poll->end_date->format('Y-m-d'))" required />
                                    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Candidate Selection -->
                            <div>
                                <x-input-label for="candidates" :value="__('Select Candidates (Minimum 2)')" />
                                <div class="mt-2 max-h-64 overflow-y-auto border border-gray-300 rounded-md p-4 bg-gray-50">
                                    @forelse($candidates as $candidate)
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" id="candidate_{{ $candidate->id }}" name="candidates[]" value="{{ $candidate->id }}" class="mr-3" {{ in_array($candidate->id, $poll->candidates->pluck('id')->toArray()) || in_array($candidate->id, old('candidates', [])) ? 'checked' : '' }}>
                                            <label for="candidate_{{ $candidate->id }}" class="flex-1">
                                                <span class="font-medium">{{ $candidate->name }}</span>
                                                <span class="text-sm text-gray-500 ml-2">({{ $candidate->party }} - {{ $candidate->constituency }})</span>
                                                @if(in_array($candidate->id, $poll->candidates->pluck('id')->toArray()))
                                                    <span class="text-xs text-blue-600 ml-2">(Currently assigned)</span>
                                                @endif
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-gray-500">No approved candidates available. Please approve candidates first.</p>
                                    @endforelse
                                </div>
                                <x-input-error :messages="$errors->get('candidates')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('officer.polls.show', $poll) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Update Poll') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
