@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Rapports des candidats') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">Rapport des candidats</h3>
                        <p class="text-sm text-gray-500">Filtrer et exporter les données des candidats.</p>
                    </div>

                    <!-- Filtres -->
                    <form method="GET" action="{{ route('admin.reports.candidates') }}" class="mb-6">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <x-input-label for="party" :value="__('Parti')" />
                                <select id="party" name="party" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">Tous les partis</option>
                                    @foreach($parties as $party)
                                        <option value="{{ $party }}" {{ request('party') === $party ? 'selected' : '' }}>{{ $party }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="constituency" :value="__('Circonscription')" />
                                <select id="constituency" name="constituency" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">Toutes les circonscriptions</option>
                                    @foreach($constituencies as $constituency)
                                        <option value="{{ $constituency }}" {{ request('constituency') === $constituency ? 'selected' : '' }}>{{ $constituency }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end space-x-2">
                                <x-primary-button type="submit">Filtrer</x-primary-button>
                                <a href="{{ route('admin.reports.candidates', ['export' => 'csv']) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-800 focus:ring-2 focus:ring-green-200 active:bg-green-600 transition ease-in-out duration-150">
                                    Exporter CSV
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Results -->
                    @if($candidates->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parti</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Circonscription</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poste</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scrutins</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total des votes</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créé le</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($candidates as $candidate)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $candidate->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->party }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->constituency }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->position }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->polls->count() }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->votes->count() }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $candidate->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 text-sm text-gray-500">
                            Affichage de {{ $candidates->count() }} candidats
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500">Aucun candidat trouvé correspondant à vos critères.</p>
                        </div>
                    @endif

                    <!-- Bouton retour -->
                    <div class="mt-8">
                        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 active:bg-gray-400 transition ease-in-out duration-150">
                            Retour aux rapports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
