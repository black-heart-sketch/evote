@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Edit Candidate') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Update Candidate Profile</h3>
                        <p class="text-sm text-gray-500">Modify details and update the campaign information.</p>
                    </div>

                    <form method="POST" action="{{ route('candidate-manager.candidates.update', $candidate) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">
                            <!-- Basic Information -->
                            <div>
                                <h4 class="font-medium mb-3">Basic Information</h4>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label for="name" :value="__('Full Name')" />
                                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $candidate->name)" required />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="position" :value="__('Position Seeking')" />
                                        <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position', $candidate->position)" required />
                                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="party" :value="__('Political Party')" />
                                        <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party', $candidate->party)" required />
                                        <x-input-error :messages="$errors->get('party')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="constituency" :value="__('Constituency')" />
                                        <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" :value="old('constituency', $candidate->constituency)" required />
                                        <x-input-error :messages="$errors->get('constituency')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Campaign Information -->
                            <div>
                                <h4 class="font-medium mb-3">Campaign Information</h4>
                                <div class="space-y-4">
                                    <div>
                                        <x-input-label for="slogan" :value="__('Campaign Slogan (Optional)')" />
                                        <x-text-input id="slogan" name="slogan" type="text" class="mt-1 block w-full" :value="old('slogan', $candidate->slogan)" />
                                        <x-input-error :messages="$errors->get('slogan')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="program" :value="__('Political Program (Optional)')" />
                                        <textarea id="program" name="program" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="3">{{ old('program', $candidate->program) }}</textarea>
                                        <x-input-error :messages="$errors->get('program')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="campaign_description" :value="__('Campaign Description (Optional)')" />
                                        <textarea id="campaign_description" name="campaign_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('campaign_description', $candidate->campaign_description) }}</textarea>
                                        <x-input-error :messages="$errors->get('campaign_description')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Campaign Period -->
                            <div>
                                <h4 class="font-medium mb-3">Campaign Period (Optional)</h4>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label for="start_date" :value="__('Campaign Start Date')" />
                                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', optional($candidate->start_date)->format('Y-m-d'))" />
                                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('Campaign End Date')" />
                                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', optional($candidate->end_date)->format('Y-m-d'))" />
                                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Photo -->
                            <div>
                                <h4 class="font-medium mb-3">Profile Photo (Optional)</h4>
                                <div class="grid gap-4 md:grid-cols-2 items-center">
                                    <div>
                                        <x-input-label for="photo" :value="__('Upload New Photo')" />
                                        <input id="photo" name="photo" type="file" class="mt-1 block w-full" accept="image/*" />
                                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                                        <p class="text-xs text-gray-500 mt-1">Maximum file size: 2MB. Supported formats: JPG, PNG, GIF</p>
                                    </div>
                                    <div class="text-right">
                                        @if($candidate->photo_path)
                                            <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="inline-block w-24 h-24 rounded-full object-cover">
                                        @else
                                            <div class="inline-flex w-24 h-24 rounded-full bg-gray-200 items-center justify-center">
                                                <span class="text-gray-500">No photo</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('candidate-manager.candidates.show', $candidate) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Save Changes') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
