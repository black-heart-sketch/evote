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
    @else
        <x-user-dashboard :polls="\App\Models\Poll::count()" :votes="auth()->user()->votes()->count()" />
    @endif
@endsection
