@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Create Candidate') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Create New Candidate</h3>
                        <p class="text-sm text-gray-500">Add a new candidate to the system and assign to a candidate manager.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.candidates.store') }}">
                        @csrf

                        <!-- Hidden field for created_by -->
                        <input type="hidden" name="created_by" value="{{ auth()->id() }}">

                        <div class="grid gap-6 md:grid-cols-2">
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Position -->
                            <div>
                                <x-input-label for="position" :value="__('Position')" />
                                <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position')" required />
                                <x-input-error :messages="$errors->get('position')" class="mt-2" />
                            </div>

                            <!-- Party -->
                            <div>
                                <x-input-label for="party" :value="__('Party')" />
                                <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party')" required />
                                <x-input-error :messages="$errors->get('party')" class="mt-2" />
                            </div>

                            <!-- Constituency -->
                            <div class="md:col-span-2">
                                <x-input-label for="constituency" :value="__('Constituency')" />
                                <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" :value="old('constituency')" required />
                                <x-input-error :messages="$errors->get('constituency')" class="mt-2" />
                            </div>

                            <!-- Slogan -->
                            <div class="md:col-span-2">
                                <x-input-label for="slogan" :value="__('Slogan')" />
                                <x-text-input id="slogan" name="slogan" type="text" class="mt-1 block w-full" :value="old('slogan')" />
                                <x-input-error :messages="$errors->get('slogan')" class="mt-2" />
                            </div>

                            <!-- Program -->
                            <div class="md:col-span-2">
                                <x-input-label for="program" :value="__('Program')" />
                                <textarea id="program" name="program" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('program') }}</textarea>
                                <x-input-error :messages="$errors->get('program')" class="mt-2" />
                            </div>

                            <!-- Campaign Description -->
                            <div class="md:col-span-2">
                                <x-input-label for="campaign_description" :value="__('Campaign Description')" />
                                <textarea id="campaign_description" name="campaign_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('campaign_description') }}</textarea>
                                <x-input-error :messages="$errors->get('campaign_description')" class="mt-2" />
                            </div>

                            <!-- Start Date -->
                            <div>
                                <x-input-label for="start_date" :value="__('Campaign Start Date')" />
                                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" />
                                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                            </div>

                            <!-- End Date -->
                            <div>
                                <x-input-label for="end_date" :value="__('Campaign End Date')" />
                                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" />
                                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                            </div>

                            <!-- Candidate Manager -->
                            <div class="md:col-span-2">
                                <x-input-label for="candidate_manager_id" :value="__('Assign to Candidate Manager (Optional)')" />
                                <select id="candidate_manager_id" name="candidate_manager_id" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">-- Select a Candidate Manager --</option>
                                    @foreach($candidateManagers as $manager)
                                        <option value="{{ $manager->id }}" {{ old('candidate_manager_id') == $manager->id ? 'selected' : '' }}>{{ $manager->name }} ({{ $manager->email }})</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('candidate_manager_id')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Only users with the Candidate Manager role will appear here.</p>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('admin.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Create Candidate') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
