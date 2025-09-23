@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Dashboard') }}
    </h2>
@endsection

@section('content')
    @if(auth()->user()->hasRole('Admin'))
        <x-admin-dashboard :stats="[
            'total_users' => \App\Models\User::count(),
            'total_candidates' => \App\Models\Candidate::count(),
            'total_polls' => \App\Models\Poll::count(),
            'total_votes' => \App\Models\Vote::count(),
        ]" />
    @elseif(auth()->user()->hasRole('ElectionOfficer'))
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-emerald-700">Tableau de bord de l’agent électoral</h3>
                            <p class="text-sm text-gray-500">Gérez les candidats, les scrutins et consultez les analyses.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('approval_status', 'pending')->count() }}</div>
                                    <div class="text-sm text-gray-500">Candidats en attente</div>
                                    <a href="{{ route('officer.candidates.pending') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Examiner</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Poll::count() }}</div>
                                    <div class="text-sm text-gray-500">Scrutins au total</div>
                                    <a href="{{ route('officer.polls.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Gérer</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">{{ \App\Models\Candidate::where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Candidats approuvés</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Vote::count() }}</div>
                                    <div class="text-sm text-gray-500">Votes au total</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Actions rapides</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('officer.analytics') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">Voir les analyses</div>
                                    <div class="text-sm text-blue-600">Statistiques détaillées et informations</div>
                                </a>
                                <a href="{{ route('officer.candidates.pending') }}" class="block p-4 bg-yellow-50 border border-yellow-200 rounded hover:bg-yellow-100">
                                    <div class="font-medium text-yellow-700">Examiner les candidats</div>
                                    <div class="text-sm text-yellow-600">Approuver ou rejeter les candidatures</div>
                                </a>
                                <a href="{{ route('officer.elections.index') }}" class="block p-4 bg-emerald-50 border border-emerald-200 rounded hover:bg-emerald-100">
                                    <div class="font-medium text-emerald-700">Gérer les élections</div>
                                    <div class="text-sm text-emerald-600">Créer et gérer des élections</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->hasRole('CandidateManager'))
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-emerald-700">Tableau de bord du gestionnaire de candidats</h3>
                            <p class="text-sm text-gray-500">Gérez vos candidats et suivez leurs scrutins.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->count() }}</div>
                                    <div class="text-sm text-gray-500">Mes candidats</div>
                                    <a href="{{ route('candidate-manager.candidates.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Voir</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->where('approval_status', 'pending')->count() }}</div>
                                    <div class="text-sm text-gray-500">En attente d’approbation</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Approuvés</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">
                                        {{ \App\Models\Poll::whereHas('candidates', function($q){ $q->where('candidate_manager_id', auth()->id()); })->count() }}
                                    </div>
                                    <div class="text-sm text-gray-500">Scrutins avec mes candidats</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Actions rapides</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('candidate-manager.candidates.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">Gérer les candidats</div>
                                    <div class="text-sm text-blue-600">Voir et mettre à jour les candidats liés</div>
                                </a>
                                <a href="{{ route('candidate-manager.polls.index') }}" class="block p-4 bg-purple-50 border border-purple-200 rounded hover:bg-purple-100">
                                    <div class="font-medium text-purple-700">Voir les scrutins</div>
                                    <div class="text-sm text-purple-600">Voir les scrutins incluant vos candidats</div>
                                </a>
                            </div>
                        </div>

                        @php($__managedCount = \App\Models\Candidate::where('candidate_manager_id', auth()->id())->count())
                        @if($__managedCount === 0)
                            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded">
                                Vous n’êtes lié à aucun candidat pour le moment. Veuillez contacter un administrateur ou un agent électoral pour être lié à un candidat avant de pouvoir gérer les profils.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->hasRole('Voter'))
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-emerald-700">Tableau de bord du votant</h3>
                            <p class="text-sm text-gray-500">Parcourez les candidats et participez aux scrutins actifs.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Candidats approuvés</div>
                                    <a href="{{ route('voter.candidates.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Parcourir</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Poll::where('status', \App\Models\Poll::STATUS_ACTIVE)->where('is_active', true)->whereDate('start_date', '<=', now()->toDateString())->whereDate('end_date', '>=', now()->toDateString())->count() }}</div>
                                    <div class="text-sm text-gray-500">Scrutins actifs</div>
                                    <a href="{{ route('voter.polls.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">Voter</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">{{ auth()->user()->votes()->count() }}</div>
                                    <div class="text-sm text-gray-500">Vos votes</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Actions rapides</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('voter.candidates.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">Parcourir les candidats</div>
                                    <div class="text-sm text-blue-600">Rechercher et filtrer les candidats approuvés</div>
                                </a>
                                <a href="{{ route('voter.polls.index') }}" class="block p-4 bg-emerald-50 border border-emerald-200 rounded hover:bg-emerald-100">
                                    <div class="font-medium text-emerald-700">Scrutins actifs</div>
                                    <div class="text-sm text-emerald-600">Trouver les scrutins ouverts au vote</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <x-user-dashboard :polls="\App\Models\Poll::count()" :votes="auth()->user()->votes()->count()" />
    @endif
@endsection
