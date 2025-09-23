@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Créer un Candidat') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Créer un nouveau candidat</h3>
                        <p class="text-sm text-gray-500">Ajoutez un nouveau candidat au système et assignez-le à un gestionnaire de candidats.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.candidates.store') }}">
                        @csrf

                        <!-- Champ caché pour created_by -->
                        <input type="hidden" name="created_by" value="{{ auth()->id() }}">

                        <div class="grid gap-6 md:grid-cols-2">
                            <!-- Nom -->
                            <div class="md:col-span-2">
                                <x-input-label for="name" :value="__('Nom')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Poste -->
                            <div>
                                <x-input-label for="position" :value="__('Poste')" />
                                <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position')" required />
                                <x-input-error :messages="$errors->get('position')" class="mt-2" />
                            </div>

                            <!-- Parti -->
                            <div>
                                <x-input-label for="party" :value="__('Parti')" />
                                <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party')" required />
                                <x-input-error :messages="$errors->get('party')" class="mt-2" />
                            </div>

                            <!-- Circonscription -->
                            <div class="md:col-span-2">
                                <x-input-label for="constituency" :value="__('Circonscription')" />
                                <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" :value="old('constituency')" required />
                                <x-input-error :messages="$errors->get('constituency')" class="mt-2" />
                            </div>

                            <!-- Slogan -->
                            <div class="md:col-span-2">
                                <x-input-label for="slogan" :value="__('Slogan')" />
                                <x-text-input id="slogan" name="slogan" type="text" class="mt-1 block w-full" :value="old('slogan')" />
                                <x-input-error :messages="$errors->get('slogan')" class="mt-2" />
                            </div>

                            <!-- Programme -->
                            <div class="md:col-span-2">
                                <x-input-label for="program" :value="__('Programme')" />
                                <textarea id="program" name="program" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('program') }}</textarea>
                                <x-input-error :messages="$errors->get('program')" class="mt-2" />
                            </div>

                            <!-- Description de la campagne -->
                            <div class="md:col-span-2">
                                <x-input-label for="campaign_description" :value="__('Description de la campagne')" />
                                <textarea id="campaign_description" name="campaign_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('campaign_description') }}</textarea>
                                <x-input-error :messages="$errors->get('campaign_description')" class="mt-2" />
                            </div>

                            <!-- Date de début -->
                            <div>
                                <x-input-label for="start_date" :value="__('Date de début de campagne')" />
                                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" />
                                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                            </div>

                            <!-- Date de fin -->
                            <div>
                                <x-input-label for="end_date" :value="__('Date de fin de campagne')" />
                                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" />
                                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                            </div>

                            <!-- Gestionnaire de candidat -->
                            <div class="md:col-span-2">
                                <x-input-label for="candidate_manager_id" :value="__('Assigner à un gestionnaire de candidats (Optionnel)')" />
                                <select id="candidate_manager_id" name="candidate_manager_id" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">-- Sélectionner un gestionnaire de candidats --</option>
                                    @foreach($candidateManagers as $manager)
                                        <option value="{{ $manager->id }}" {{ old('candidate_manager_id') == $manager->id ? 'selected' : '' }}>{{ $manager->name }} ({{ $manager->email }})</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('candidate_manager_id')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Seuls les utilisateurs avec le rôle de gestionnaire de candidats apparaîtront ici.</p>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('admin.candidates.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                                Annuler
                            </a>

                            <x-primary-button>
                                {{ __('Créer le candidat') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
