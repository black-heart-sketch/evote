<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Poll;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CandidateManagerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $managedCandidates = $user->managedCandidates()->with(['polls'])->get();

        $stats = [
            'total_managed' => $managedCandidates->count(),
            'pending_approval' => $managedCandidates->where('approval_status', 'pending')->count(),
            'approved' => $managedCandidates->where('approval_status', 'approved')->count(),
            'rejected' => $managedCandidates->where('approval_status', 'rejected')->count(),
            'active_polls' => $managedCandidates->sum(function ($candidate) {
                return $candidate->polls->where('is_active', true)->count();
            }),
        ];

        $recent_polls = Poll::whereHas('candidates', function ($query) use ($user) {
            $query->where('candidate_manager_id', $user->id);
        })
        ->with(['candidates' => function ($query) {
            $query->where('candidate_manager_id', Auth::id());
        }])
        ->withCount(['votes', 'candidates'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        return view('candidate-manager.dashboard', compact('managedCandidates', 'stats', 'recent_polls'));
    }

    public function candidatesIndex()
    {
        $candidates = Auth::user()->managedCandidates()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('candidate-manager.candidates.index', compact('candidates'));
    }

    public function candidatesCreate()
    {
        return view('candidate-manager.candidates.create');
    }

    public function candidatesStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'party' => ['required', 'string', 'max:255'],
            'constituency' => ['required', 'string', 'max:255'],
            'slogan' => ['nullable', 'string', 'max:500'],
            'program' => ['nullable', 'string', 'max:1000'],
            'campaign_description' => ['nullable', 'string', 'max:2000'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'photo' => ['nullable', 'image', 'max:2048'], // 2MB max
        ]);

        $validated['created_by'] = Auth::id();
        $validated['candidate_manager_id'] = Auth::id();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('candidates', 'public');
        }

        $candidate = Candidate::create($validated);

        return redirect()->route('candidate-manager.candidates.show', $candidate)
            ->with('status', 'Candidate profile created successfully and submitted for approval.');
    }

    public function candidatesShow(Candidate $candidate)
    {
        // Ensure the candidate belongs to this manager
        if ($candidate->candidate_manager_id !== Auth::id()) {
            return redirect()->route('candidate-manager.candidates.index')
                ->with('error', 'You are not linked to this candidate. Ask an Admin or Election Officer to link you.');
        }

        $candidate->load([
            'creator',
            'approver',
            'polls' => function ($q) {
                $q->withCount(['votes', 'candidates']);
            },
        ]);

        return view('candidate-manager.candidates.show', compact('candidate'));
    }

    public function candidatesEdit(Candidate $candidate)
    {
        // Ensure the candidate belongs to this manager
        if ($candidate->candidate_manager_id !== Auth::id()) {
            return redirect()->route('candidate-manager.candidates.index')
                ->with('error', 'You are not linked to this candidate. Ask an Admin or Election Officer to link you.');
        }

        return view('candidate-manager.candidates.edit', compact('candidate'));
    }

    public function candidatesUpdate(Request $request, Candidate $candidate)
    {
        // Ensure the candidate belongs to this manager
        if ($candidate->candidate_manager_id !== Auth::id()) {
            return redirect()->route('candidate-manager.candidates.index')
                ->with('error', 'You are not linked to this candidate. Ask an Admin or Election Officer to link you.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'party' => ['required', 'string', 'max:255'],
            'constituency' => ['required', 'string', 'max:255'],
            'slogan' => ['nullable', 'string', 'max:500'],
            'program' => ['nullable', 'string', 'max:1000'],
            'campaign_description' => ['nullable', 'string', 'max:2000'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'photo' => ['nullable', 'image', 'max:2048'], // 2MB max
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($candidate->photo_path) {
                Storage::disk('public')->delete($candidate->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('candidates', 'public');
        }

        $candidate->update($validated);

        return redirect()->route('candidate-manager.candidates.show', $candidate)
            ->with('status', 'Candidate profile updated successfully.');
    }

    public function candidatesDestroy(Candidate $candidate)
    {
        // Ensure the candidate belongs to this manager
        if ($candidate->candidate_manager_id !== Auth::id()) {
            abort(403, 'Access denied.');
        }

        // Only allow deletion if candidate is not approved
        if ($candidate->approval_status === 'approved') {
            return back()->with('error', 'Cannot delete an approved candidate. Contact admin.');
        }

        // Delete photo if exists
        if ($candidate->photo_path) {
            Storage::disk('public')->delete($candidate->photo_path);
        }

        $candidate->delete();

        return redirect()->route('candidate-manager.candidates.index')
            ->with('status', 'Candidate deleted successfully.');
    }

    public function pollsIndex()
    {
        $polls = Poll::whereHas('candidates', function ($query) {
            $query->where('candidate_manager_id', Auth::id());
        })
        ->with(['candidates' => function ($query) {
            $query->where('candidate_manager_id', Auth::id());
        }])
        ->withCount('votes')
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('candidate-manager.polls.index', compact('polls'));
    }

    public function pollsShow(Poll $poll)
    {
        // Ensure this manager has candidates in this poll
        $hasCandidatesInPoll = $poll->candidates()->where('candidate_manager_id', Auth::id())->exists();
        if (!$hasCandidatesInPoll) {
            abort(403, 'Access denied.');
        }

        $poll->load(['creator', 'candidates', 'votes.voter']);
        $managedCandidates = $poll->candidates->where('candidate_manager_id', Auth::id());

        return view('candidate-manager.polls.show', compact('poll', 'managedCandidates'));
    }
}
