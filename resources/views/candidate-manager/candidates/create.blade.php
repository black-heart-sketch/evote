@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Créer un nouveau candidat') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Créer un profil candidat</h3>
                        <p class="text-sm text-gray-500">Remplissez les informations pour créer un nouveau profil de candidat.</p>
                    </div>

                    <form method="POST" action="{{ route('candidate-manager.candidates.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="space-y-6">
                            <!-- Informations de base -->
                            <div>
                                <h4 class="font-medium mb-3">Informations de base</h4>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label for="name" :value="__('Nom complet')" />
                                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="position" :value="__('Poste recherché')" />
                                        <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position')" required />
                                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="party" :value="__('Parti politique')" />
                                        <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party')" required />
                                        <x-input-error :messages="$errors->get('party')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="constituency" :value="__('Circonscription')" />
                                        <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" :value="old('constituency')" required />
                                        <x-input-error :messages="$errors->get('constituency')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Informations de campagne -->
                            <div>
                                <h4 class="font-medium mb-3">Informations de campagne</h4>
                                <div class="space-y-4">
                                    <div>
                                        <x-input-label for="slogan" :value="__('Slogan de campagne (optionnel)')" />
                                        <x-text-input id="slogan" name="slogan" type="text" class="mt-1 block w-full" :value="old('slogan')" />
                                        <x-input-error :messages="$errors->get('slogan')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="program" :value="__('Programme politique (optionnel)')" />
                                        <textarea id="program" name="program" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="3">{{ old('program') }}</textarea>
                                        <x-input-error :messages="$errors->get('program')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="campaign_description" :value="__('Description de la campagne (optionnel)')" />
                                        <textarea id="campaign_description" name="campaign_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('campaign_description') }}</textarea>
                                        <x-input-error :messages="$errors->get('campaign_description')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Période de campagne -->
                            <div>
                                <h4 class="font-medium mb-3">Période de campagne (optionnel)</h4>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label for="start_date" :value="__('Date de début de campagne')" />
                                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" />
                                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('Date de fin de campagne')" />
                                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" />
                                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Photo de profil -->
                            <div>
                                <h4 class="font-medium mb-3">Photo de profil (optionnel)</h4>
                                <div>
                                    <x-input-label for="photo" :value="__('Télécharger une photo')" />
                                    <input id="photo" name="photo" type="file" class="mt-1 block w-full" accept="image/*" />
                                    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                                    <p class="text-xs text-gray-500 mt-1">Taille maximale du fichier : 2 Mo. Formats pris en charge : JPG, PNG, GIF</p>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('candidate-manager.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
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
