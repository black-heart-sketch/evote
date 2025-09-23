<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoterController extends Controller
{
    // Browse approved candidates with optional filters
    public function candidatesIndex(Request $request)
    {
        $query = Candidate::query()->where('approval_status', 'approved');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('party', 'like', "%$search%")
                  ->orWhere('position', 'like', "%$search%")
                  ->orWhere('constituency', 'like', "%$search%");
            });
        }
        if ($party = $request->string('party')->toString()) {
            $query->where('party', $party);
        }
        if ($position = $request->string('position')->toString()) {
            $query->where('position', $position);
        }
        if ($constituency = $request->string('constituency')->toString()) {
            $query->where('constituency', $constituency);
        }

        $candidates = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('voter.candidates.index', compact('candidates'));
    }

    // List active polls the voter can participate in
    public function pollsIndex()
    {
        $today = now()->toDateString();
        $polls = Poll::query()
            ->where('status', Poll::STATUS_ACTIVE)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->with(['candidates'])
            ->withCount('votes')
            ->orderBy('end_date')
            ->paginate(10);

        return view('voter.polls.index', compact('polls'));
    }

    public function pollsShow(Poll $poll)
    {
        $poll->load(['candidates']);
        $user = Auth::user();
        $canVote = $poll->canVote($user);
        $hasVoted = $poll->votes()->where('voter_id', $user->id)->exists();

        return view('voter.polls.show', compact('poll', 'canVote', 'hasVoted'));
    }

    public function vote(Request $request, Poll $poll)
    {
        $user = Auth::user();

        // Basic constraints
        if (!$poll->isOngoing()) {
            return back()->with('error', 'This poll is not currently open for voting.');
        }

        // Validate candidate selection
        $validated = $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id']
        ]);

        // Ensure the candidate belongs to this poll
        if (!$poll->candidates()->where('candidates.id', $validated['candidate_id'])->exists()) {
            return back()->with('error', 'Selected candidate is not part of this poll.');
        }

        // Enforce one-vote-per-poll server-side
        $already = Vote::where('poll_id', $poll->id)->where('voter_id', $user->id)->exists();
        if ($already) {
            return back()->with('error', 'You have already voted in this poll.');
        }

        // Enforce max votes per voter if multi-vote polls are used
        $currentCount = Vote::where('poll_id', $poll->id)->where('voter_id', $user->id)->count();
        if ($currentCount >= ($poll->max_votes_per_voter ?? 1)) {
            return back()->with('error', 'You have reached the maximum number of votes for this poll.');
        }

        Vote::create([
            'poll_id' => $poll->id,
            'candidate_id' => $validated['candidate_id'],
            'voter_id' => $user->id,
        ]);

        return redirect()->route('voter.polls.show', $poll)->with('status', 'Your vote has been recorded.');
    }
}
