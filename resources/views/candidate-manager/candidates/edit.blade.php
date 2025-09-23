@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Modifier le candidat') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Mettre à jour le profil du candidat</h3>
                        <p class="text-sm text-gray-500">Modifiez les informations et mettez à jour les détails de la campagne.</p>
                    </div>

                    <form method="POST" action="{{ route('candidate-manager.candidates.update', $candidate) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">
                            <!-- Informations de base -->
                            <div>
                                <h4 class="font-medium mb-3">Informations de base</h4>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label for="name" :value="__('Nom complet')" />
                                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $candidate->name)" required />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="position" :value="__('Poste recherché')" />
                                        <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position', $candidate->position)" required />
                                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="party" :value="__('Parti politique')" />
                                        <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party', $candidate->party)" required />
                                        <x-input-error :messages="$errors->get('party')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="constituency" :value="__('Circonscription')" />
                                        <x-text-input id="constituency" name="constituency" type="text" class="mt-1 block w-full" :value="old('constituency', $candidate->constituency)" required />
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
                                        <x-text-input id="slogan" name="slogan" type="text" class="mt-1 block w-full" :value="old('slogan', $candidate->slogan)" />
                                        <x-input-error :messages="$errors->get('slogan')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="program" :value="__('Programme politique (optionnel)')" />
                                        <textarea id="program" name="program" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="3">{{ old('program', $candidate->program) }}</textarea>
                                        <x-input-error :messages="$errors->get('program')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="campaign_description" :value="__('Description de la campagne (optionnel)')" />
                                        <textarea id="campaign_description" name="campaign_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4">{{ old('campaign_description', $candidate->campaign_description) }}</textarea>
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
                                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', optional($candidate->start_date)->format('Y-m-d'))" />
                                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('Date de fin de campagne')" />
                                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', optional($candidate->end_date)->format('Y-m-d'))" />
                                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Photo de profil -->
                            <div>
                                <h4 class="font-medium mb-3">Photo de profil (optionnel)</h4>
                                <div class="grid gap-4 md:grid-cols-2 items-center">
                                    <div>
                                        <x-input-label for="photo" :value="__('Télécharger une nouvelle photo')" />
                                        <input id="photo" name="photo" type="file" class="mt-1 block w-full" accept="image/*" />
                                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                                        <p class="text-xs text-gray-500 mt-1">Taille maximale du fichier : 2 Mo. Formats pris en charge : JPG, PNG, GIF</p>
                                    </div>
                                    <div class="text-right">
                                        @if($candidate->photo_path)
                                            <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="inline-block w-24 h-24 rounded-full object-cover">
                                        @else
                                            <div class="inline-flex w-24 h-24 rounded-full bg-gray-200 items-center justify-center">
                                                <span class="text-gray-500">Pas de photo</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="mt-8 flex items-center justify-between">
                            <a href="{{ route('candidate-manager.candidates.show', $candidate) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Annuler
                            </a>

                            <x-primary-button>
                                {{ __('Enregistrer les modifications') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
