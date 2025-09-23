<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ElectionOfficerController;
use App\Http\Controllers\CandidateManagerController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\Route;

// Public landing pages (no controllers needed)
Route::view('/', 'landing')->name('home');
Route::view('/landing', 'landing')->name('landing');
Route::view('/welcome', 'welcome')->name('welcome');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.updateRole');
    Route::patch('/users/{user}/status', [AdminController::class, 'updateUserStatus'])->name('users.updateStatus');
    Route::get('/candidates', [AdminController::class, 'candidatesIndex'])->name('candidates.index');
    Route::get('/candidates/create', [AdminController::class, 'candidatesCreate'])->name('candidates.create');
    Route::post('/candidates', [AdminController::class, 'candidatesStore'])->name('candidates.store');
    Route::get('/candidates/{candidate}', [AdminController::class, 'candidatesShow'])->name('candidates.show');
    Route::get('/reports', [AdminController::class, 'reportsIndex'])->name('reports.index');
    Route::get('/reports/users', [AdminController::class, 'userReports'])->name('reports.users');
    Route::get('/reports/elections', [AdminController::class, 'electionReports'])->name('reports.elections');
    Route::get('/reports/candidates', [AdminController::class, 'candidateReports'])->name('reports.candidates');
});

// Election Officer routes
Route::middleware(['auth', 'election_officer'])->prefix('officer')->name('officer.')->group(function () {
    Route::get('/analytics', [ElectionOfficerController::class, 'analytics'])->name('analytics');
    Route::get('/candidates/pending', [ElectionOfficerController::class, 'pendingCandidates'])->name('candidates.pending');
    Route::patch('/candidates/{candidate}/approve', [ElectionOfficerController::class, 'approveCandidate'])->name('candidates.approve');
    Route::patch('/candidates/{candidate}/reject', [ElectionOfficerController::class, 'rejectCandidate'])->name('candidates.reject');

    // Enhanced Election Management
    Route::get('/elections', [ElectionOfficerController::class, 'electionsIndex'])->name('elections.index');
    Route::get('/elections/create', [ElectionOfficerController::class, 'electionsCreate'])->name('elections.create');
    Route::post('/elections', [ElectionOfficerController::class, 'electionsStore'])->name('elections.store');
    Route::get('/elections/{election}', [ElectionOfficerController::class, 'electionsShow'])->name('elections.show');
    Route::get('/elections/{election}/edit', [ElectionOfficerController::class, 'electionsEdit'])->name('elections.edit');
    Route::patch('/elections/{election}', [ElectionOfficerController::class, 'electionsUpdate'])->name('elections.update');
    Route::delete('/elections/{election}', [ElectionOfficerController::class, 'pollsDestroy'])->name('elections.destroy');
    Route::patch('/elections/{election}/activate', [ElectionOfficerController::class, 'electionsActivate'])->name('elections.activate');
    Route::patch('/elections/{election}/deactivate', [ElectionOfficerController::class, 'electionsDeactivate'])->name('elections.deactivate');
    Route::patch('/elections/{election}/close', [ElectionOfficerController::class, 'electionsClose'])->name('elections.close');
    Route::get('/elections/{election}/results', [ElectionOfficerController::class, 'electionsResults'])->name('elections.results');

    // Legacy Poll Management (keeping for backward compatibility)
    Route::get('/polls', [ElectionOfficerController::class, 'pollsIndex'])->name('polls.index');
    Route::get('/polls/create', [ElectionOfficerController::class, 'pollsCreate'])->name('polls.create');
    Route::post('/polls', [ElectionOfficerController::class, 'pollsStore'])->name('polls.store');
    Route::get('/polls/{poll}', [ElectionOfficerController::class, 'pollsShow'])->name('polls.show');
    Route::get('/polls/{poll}/edit', [ElectionOfficerController::class, 'pollsEdit'])->name('polls.edit');
    Route::patch('/polls/{poll}', [ElectionOfficerController::class, 'pollsUpdate'])->name('polls.update');
    Route::delete('/polls/{poll}', [ElectionOfficerController::class, 'pollsDestroy'])->name('polls.destroy');
    Route::patch('/polls/{poll}/add-candidate', [ElectionOfficerController::class, 'pollsAddCandidate'])->name('polls.add-candidate');
    Route::patch('/polls/{poll}/remove-candidate', [ElectionOfficerController::class, 'pollsRemoveCandidate'])->name('polls.remove-candidate');
});

// Candidate Manager routes
Route::middleware(['auth', 'candidate_manager'])->prefix('candidate-manager')->name('candidate-manager.')->group(function () {
    Route::get('/dashboard', [CandidateManagerController::class, 'dashboard'])->name('dashboard');

    // Candidate Management
    Route::get('/candidates', [CandidateManagerController::class, 'candidatesIndex'])->name('candidates.index');
    Route::get('/candidates/{candidate}', [CandidateManagerController::class, 'candidatesShow'])->name('candidates.show');
    Route::get('/candidates/{candidate}/edit', [CandidateManagerController::class, 'candidatesEdit'])->name('candidates.edit');
    Route::patch('/candidates/{candidate}', [CandidateManagerController::class, 'candidatesUpdate'])->name('candidates.update');

    // Poll Management (view associated polls)
    Route::get('/polls', [CandidateManagerController::class, 'pollsIndex'])->name('polls.index');
    Route::get('/polls/{poll}', [CandidateManagerController::class, 'pollsShow'])->name('polls.show');
});

// Voter routes
Route::middleware(['auth', 'voter'])->prefix('voter')->name('voter.')->group(function () {
    // Browse approved candidates
    Route::get('/candidates', [VoterController::class, 'candidatesIndex'])->name('candidates.index');

    // Active polls
    Route::get('/polls', [VoterController::class, 'pollsIndex'])->name('polls.index');
    Route::get('/polls/{poll}', [VoterController::class, 'pollsShow'])->name('polls.show');
    Route::post('/polls/{poll}/vote', [VoterController::class, 'vote'])->name('polls.vote');
});

// User routes
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
