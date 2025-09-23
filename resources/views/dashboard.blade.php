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
                            <h3 class="text-lg font-medium text-emerald-700">Election Officer Dashboard</h3>
                            <p class="text-sm text-gray-500">Manage candidates, polls, and view analytics.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('approval_status', 'pending')->count() }}</div>
                                    <div class="text-sm text-gray-500">Pending Candidates</div>
                                    <a href="{{ route('officer.candidates.pending') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Review</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Poll::count() }}</div>
                                    <div class="text-sm text-gray-500">Total Polls</div>
                                    <a href="{{ route('officer.polls.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Manage</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">{{ \App\Models\Candidate::where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Approved Candidates</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Vote::count() }}</div>
                                    <div class="text-sm text-gray-500">Total Votes</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Quick Actions</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('officer.analytics') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">View Analytics</div>
                                    <div class="text-sm text-blue-600">Detailed statistics and insights</div>
                                </a>
                                <a href="{{ route('officer.candidates.pending') }}" class="block p-4 bg-yellow-50 border border-yellow-200 rounded hover:bg-yellow-100">
                                    <div class="font-medium text-yellow-700">Review Candidates</div>
                                    <div class="text-sm text-yellow-600">Approve or reject applications</div>
                                </a>
                                <a href="{{ route('officer.elections.index') }}" class="block p-4 bg-emerald-50 border border-emerald-200 rounded hover:bg-emerald-100">
                                    <div class="font-medium text-emerald-700">Manage Elections</div>
                                    <div class="text-sm text-emerald-600">Create and manage elections</div>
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
                            <h3 class="text-lg font-medium text-emerald-700">Candidate Manager Dashboard</h3>
                            <p class="text-sm text-gray-500">Create and manage your candidates, and track their polls.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->count() }}</div>
                                    <div class="text-sm text-gray-500">My Candidates</div>
                                    <a href="{{ route('candidate-manager.candidates.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">View</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->where('approval_status', 'pending')->count() }}</div>
                                    <div class="text-sm text-gray-500">Pending Approval</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Candidate::where('candidate_manager_id', auth()->id())->where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Approved</div>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">
                                        {{ \App\Models\Poll::whereHas('candidates', function($q){ $q->where('candidate_manager_id', auth()->id()); })->count() }}
                                    </div>
                                    <div class="text-sm text-gray-500">Polls with My Candidates</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Quick Actions</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('candidate-manager.candidates.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">Manage Candidates</div>
                                    <div class="text-sm text-blue-600">View and update linked candidates</div>
                                </a>
                                <a href="{{ route('candidate-manager.polls.index') }}" class="block p-4 bg-purple-50 border border-purple-200 rounded hover:bg-purple-100">
                                    <div class="font-medium text-purple-700">View Polls</div>
                                    <div class="text-sm text-purple-600">See polls featuring your candidates</div>
                                </a>
                            </div>
                        </div>

                        @php($__managedCount = \App\Models\Candidate::where('candidate_manager_id', auth()->id())->count())
                        @if($__managedCount === 0)
                            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded">
                                You are not linked to any candidate yet. Please contact an Admin or Election Officer to be linked to a candidate before you can manage profiles.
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
                            <h3 class="text-lg font-medium text-emerald-700">Voter Dashboard</h3>
                            <p class="text-sm text-gray-500">Browse candidates and participate in active polls.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Candidate::where('approval_status', 'approved')->count() }}</div>
                                    <div class="text-sm text-gray-500">Approved Candidates</div>
                                    <a href="{{ route('voter.candidates.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Browse</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Poll::where('status', \App\Models\Poll::STATUS_ACTIVE)->where('is_active', true)->whereDate('start_date', '<=', now()->toDateString())->whereDate('end_date', '>=', now()->toDateString())->count() }}</div>
                                    <div class="text-sm text-gray-500">Active Polls</div>
                                    <a href="{{ route('voter.polls.index') }}" class="mt-2 inline-flex items-center px-3 py-1 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">Vote</a>
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="text-2xl font-bold text-purple-600">{{ auth()->user()->votes()->count() }}</div>
                                    <div class="text-sm text-gray-500">Your Votes</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-3">Quick Actions</h4>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <a href="{{ route('voter.candidates.index') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                    <div class="font-medium text-blue-700">Browse Candidates</div>
                                    <div class="text-sm text-blue-600">Search and filter approved candidates</div>
                                </a>
                                <a href="{{ route('voter.polls.index') }}" class="block p-4 bg-emerald-50 border border-emerald-200 rounded hover:bg-emerald-100">
                                    <div class="font-medium text-emerald-700">Active Polls</div>
                                    <div class="text-sm text-emerald-600">Find polls open for voting</div>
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
