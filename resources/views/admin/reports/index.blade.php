@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Reports & Analytics') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-emerald-700">{{ __('System Reports') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Generate and export reports for users, elections, and candidates.') }}</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <!-- User Reports -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">{{ __('User Reports') }}</h4>
                            <p class="text-sm text-gray-600 mb-4">{{ __('Filter and export user data by role and status.') }}</p>
                            <div class="space-y-2">
                                <a href="{{ route('admin.reports.users') }}" class="block w-full text-left px-4 py-2 bg-emerald-100 text-emerald-700 rounded hover:bg-emerald-200">{{ __('View User Report') }}</a>
                                <a href="{{ route('admin.reports.users', ['export' => 'csv']) }}" class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">{{ __('Export CSV') }}</a>
                            </div>
                        </div>

                        <!-- Election Reports -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">{{ __('Election Reports') }}</h4>
                            <p class="text-sm text-gray-600 mb-4">{{ __('View poll statistics and candidate participation.') }}</p>
                            <div class="space-y-2">
                                <a href="{{ route('admin.reports.elections') }}" class="block w-full text-left px-4 py-2 bg-emerald-100 text-emerald-700 rounded hover:bg-emerald-200">{{ __('View Election Report') }}</a>
                                <a href="{{ route('admin.reports.elections', ['export' => 'csv']) }}" class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">{{ __('Export CSV') }}</a>
                            </div>
                        </div>

                        <!-- Candidate Reports -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">{{ __('Candidate Reports') }}</h4>
                            <p class="text-sm text-gray-600 mb-4">{{ __('Filter candidates by party and constituency.') }}</p>
                            <div class="space-y-2">
                                <a href="{{ route('admin.reports.candidates') }}" class="block w-full text-left px-4 py-2 bg-emerald-100 text-emerald-700 rounded hover:bg-emerald-200">{{ __('View Candidate Report') }}</a>
                                <a href="{{ route('admin.reports.candidates', ['export' => 'csv']) }}" class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">{{ __('Export CSV') }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h4 class="font-semibold mb-3">{{ __('Quick Stats') }}</h4>
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\User::count() }}</div>
                                <div class="text-sm text-gray-500">{{ __('Total Users') }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Candidate::count() }}</div>
                                <div class="text-sm text-gray-500">{{ __('Total Candidates') }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Poll::count() }}</div>
                                <div class="text-sm text-gray-500">{{ __('Total Polls') }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-emerald-600">{{ \App\Models\Vote::count() }}</div>
                                <div class="text-sm text-gray-500">{{ __('Total Votes') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
