<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Poll;
use App\Models\Vote;
use App\Models\User;
use Illuminate\Http\Request;

class ElectionOfficerController extends Controller
{
    public function analytics()
    {
        $stats = [
            'total_candidates' => Candidate::count(),
            'pending_candidates' => Candidate::where('approval_status', 'pending')->count(),
            'approved_candidates' => Candidate::where('approval_status', 'approved')->count(),
            'rejected_candidates' => Candidate::where('approval_status', 'rejected')->count(),
            'total_polls' => Poll::count(),
            'active_polls' => Poll::where('start_date', '<=', now())->where('end_date', '>=', now())->count(),
            'total_votes' => Vote::count(),
            'total_users' => User::count(),
        ];

        $recent_candidates = Candidate::with(['creator', 'candidateManager'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_polls = Poll::with(['creator', 'candidates'])
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('officer.analytics', compact('stats', 'recent_candidates', 'recent_polls'));
    }

    public function pendingCandidates()
    {
        $candidates = Candidate::with(['creator', 'candidateManager'])
            ->where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('officer.candidates.pending', compact('candidates'));
    }

    public function approveCandidate(Request $request, Candidate $candidate)
    {
        $request->validate([
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        // Debug: Log the current status
        \Log::info('Approving candidate', [
            'candidate_id' => $candidate->id,
            'current_status' => $candidate->approval_status,
            'user_id' => auth()->id()
        ]);

        $candidate->update([
            'approval_status' => 'approved',
            'approval_note' => $request->approval_note,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Debug: Log the updated status
        \Log::info('Candidate approved', [
            'candidate_id' => $candidate->id,
            'new_status' => $candidate->fresh()->approval_status
        ]);

        return redirect()->route('officer.candidates.pending')
            ->with('status', 'Candidat « ' . $candidate->name . ' » approuvé avec succès.');
    }

    public function rejectCandidate(Request $request, Candidate $candidate)
    {
        $request->validate([
            'approval_note' => ['required', 'string', 'max:1000'],
        ]);

        $candidate->update([
            'approval_status' => 'rejected',
            'approval_note' => $request->approval_note,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('officer.candidates.pending')
            ->with('status', 'Candidat « ' . $candidate->name . ' » refusé.');
    }
    public function pollsIndex()
    {
        $polls = Poll::with(['creator', 'candidates'])
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('officer.polls.index', compact('polls'));
    }

    public function pollsCreate()
    {
        $candidates = Candidate::where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('officer.polls.create', compact('candidates'));
    }

    public function pollsStore(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'candidates' => ['required', 'array', 'min:2'],
            'candidates.*' => ['exists:candidates,id'],
        ]);

        $poll = Poll::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'created_by' => auth()->id(),
        ]);

        $poll->candidates()->attach($validated['candidates']);

        return redirect()->route('officer.polls.show', $poll)
            ->with('status', 'Scrutin créé avec succès.');
    }

    public function pollsShow(Poll $poll)
    {
        $poll->load(['creator', 'candidates', 'votes.voter']);

        $availableCandidates = Candidate::where('approval_status', 'approved')
            ->whereNotIn('id', $poll->candidates->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('officer.polls.show', compact('poll', 'availableCandidates'));
    }

    public function pollsEdit(Poll $poll)
    {
        $candidates = Candidate::where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('officer.polls.edit', compact('poll', 'candidates'));
    }

    public function pollsUpdate(Request $request, Poll $poll)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'candidates' => ['required', 'array', 'min:2'],
            'candidates.*' => ['exists:candidates,id'],
        ]);

        $poll->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        $poll->candidates()->sync($validated['candidates']);

        return redirect()->route('officer.polls.show', $poll)
            ->with('status', 'Scrutin mis à jour avec succès.');
    }

    public function pollsDestroy(Poll $poll)
    {
        $poll->candidates()->detach();
        $poll->delete();

        return redirect()->route('officer.polls.index')
            ->with('status', 'Scrutin supprimé avec succès.');
    }

    public function pollsAddCandidate(Request $request, Poll $poll)
    {
        $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
        ]);

        $poll->candidates()->attach($request->candidate_id);

        return back()->with('status', 'Candidat ajouté au scrutin avec succès.');
    }

    public function pollsRemoveCandidate(Request $request, Poll $poll)
    {
        $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
        ]);

        $poll->candidates()->detach($request->candidate_id);

        return back()->with('status', 'Candidat retiré du scrutin avec succès.');
    }

    public function electionsIndex()
    {
        $elections = Poll::with(['creator', 'candidates'])
            ->withCount(['votes', 'candidates'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $stats = [
            'total_elections' => Poll::count(),
            'active_elections' => Poll::where('is_active', true)->where('status', Poll::STATUS_ACTIVE)->count(),
            'upcoming_elections' => Poll::where('start_date', '>', now())->count(),
            'ended_elections' => Poll::where('end_date', '<', now())->orWhere('status', Poll::STATUS_CLOSED)->count(),
        ];

        return view('officer.elections.index', compact('elections', 'stats'));
    }

    public function electionsCreate()
    {
        $candidates = Candidate::where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('officer.elections.create', compact('candidates'));
    }

    public function electionsStore(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'candidates' => ['required', 'array', 'min:2'],
            'candidates.*' => ['exists:candidates,id'],
            'max_votes_per_voter' => ['nullable', 'integer', 'min:1', 'max:10'],
            'status' => ['required', 'in:draft,active'],
            'is_active' => ['boolean'],
        ]);

        $validated['created_by'] = auth()->id();
        $validated['is_active'] = $validated['is_active'] ?? ($validated['status'] === 'active');

        $election = Poll::create($validated);
        $election->candidates()->attach($validated['candidates']);

        return redirect()->route('officer.elections.show', $election)
            ->with('status', 'Élection créée avec succès.');
    }

    public function electionsShow(Poll $election)
    {
        $election->load(['creator', 'candidates', 'votes.voter']);
        $results = $election->getResults();
        $winner = $election->getWinner();

        $availableCandidates = Candidate::where('approval_status', 'approved')
            ->whereNotIn('id', $election->candidates->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('officer.elections.show', compact('election', 'results', 'winner', 'availableCandidates'));
    }

    public function electionsEdit(Poll $election)
    {
        $candidates = Candidate::where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('officer.elections.edit', compact('election', 'candidates'));
    }

    public function electionsUpdate(Request $request, Poll $election)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'candidates' => ['required', 'array', 'min:2'],
            'candidates.*' => ['exists:candidates,id'],
            'max_votes_per_voter' => ['nullable', 'integer', 'min:1', 'max:10'],
            'status' => ['required', 'in:draft,active,closed,cancelled'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $validated['is_active'] ?? ($validated['status'] === 'active');

        $election->update($validated);
        $election->candidates()->sync($validated['candidates']);

        return redirect()->route('officer.elections.show', $election)
            ->with('status', 'Élection mise à jour avec succès.');
    }

    public function electionsActivate(Poll $election)
    {
        $election->update([
            'status' => Poll::STATUS_ACTIVE,
            'is_active' => true,
            'start_date' => $election->start_date ?: now(),
        ]);

        return back()->with('status', 'Élection activée avec succès.');
    }

    public function electionsDeactivate(Poll $election)
    {
        $election->update([
            'status' => Poll::STATUS_DRAFT,
            'is_active' => false,
        ]);

        return back()->with('status', 'Élection désactivée avec succès.');
    }

    public function electionsClose(Poll $election)
    {
        $election->update([
            'status' => Poll::STATUS_CLOSED,
            'is_active' => false,
        ]);

        return back()->with('status', 'Élection clôturée avec succès.');
    }

    public function electionsResults(Poll $election)
    {
        $results = $election->getResults();
        $winner = $election->getWinner();
        $totalVotes = $election->votes()->count();

        return view('officer.elections.results', compact('election', 'results', 'winner', 'totalVotes'));
    }
}