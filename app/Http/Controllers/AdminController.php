<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Candidate;
use App\Models\Poll;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function usersIndex(Request $request)
    {
        $query = User::query();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->syncRoles([$validated['role']]);

        return back()->with('status', 'Role updated');
    }

    public function updateUserStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended,blocked'],
        ]);

        $user->update(['status' => $validated['status']]);

        return back()->with('status', 'Status updated');
    }

    public function candidatesIndex(Request $request)
    {
        $query = Candidate::query()->with(['creator', 'polls', 'votes']);

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('party', 'like', "%{$search}%")
                  ->orWhere('constituency', 'like', "%{$search}%");
            });
        }

        if ($party = $request->get('party')) {
            $query->where('party', $party);
        }

        if ($constituency = $request->get('constituency')) {
            $query->where('constituency', $constituency);
        }

        $candidates = $query->orderBy('name')->paginate(10)->withQueryString();
        $parties = Candidate::distinct()->pluck('party');
        $constituencies = Candidate::distinct()->pluck('constituency');

        return view('admin.candidates.index', compact('candidates', 'parties', 'constituencies'));
    }

    public function candidatesShow(Candidate $candidate)
    {
        $candidate->load(['creator', 'polls', 'votes.voter', 'candidateManager']);

        return view('admin.candidates.show', compact('candidate'));
    }

    public function candidatesCreate()
    {
        $candidateManagers = User::role('CandidateManager')->orderBy('name')->get();

        return view('admin.candidates.create', compact('candidateManagers'));
    }

    public function candidatesStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'party' => ['required', 'string', 'max:255'],
            'constituency' => ['required', 'string', 'max:255'],
            'slogan' => ['nullable', 'string', 'max:500'],
            'program' => ['nullable', 'string'],
            'campaign_description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'candidate_manager_id' => ['nullable', 'exists:users,id'],
            'created_by' => ['required', 'exists:users,id'],
        ]);

        // Ensure the selected user is actually a candidate manager
        if ($validated['candidate_manager_id']) {
            $manager = User::find($validated['candidate_manager_id']);
            if (!$manager || !$manager->hasRole('CandidateManager')) {
                return back()->withErrors(['candidate_manager_id' => 'Selected user is not a candidate manager.']);
            }
        }

        $candidate = Candidate::create($validated);

        return redirect()->route('admin.candidates.show', $candidate)
            ->with('status', 'Candidate created successfully.');
    }

    public function reportsIndex()
    {
        return view('admin.reports.index');
    }

    public function userReports(Request $request)
    {
        $query = User::query()->with(['roles']);

        if ($role = $request->get('role')) {
            $query->role($role);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();
        $statuses = ['active', 'suspended', 'blocked'];

        if ($request->get('export') === 'csv') {
            return $this->exportUsersToCsv($users);
        }

        return view('admin.reports.users', compact('users', 'roles', 'statuses'));
    }

    public function electionReports(Request $request)
    {
        $polls = Poll::query()
            ->with(['candidates', 'votes'])
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->get('export') === 'csv') {
            return $this->exportElectionsToCsv($polls);
        }

        return view('admin.reports.elections', compact('polls'));
    }

    public function candidateReports(Request $request)
    {
        $query = Candidate::query()->with(['votes', 'polls']);

        if ($party = $request->get('party')) {
            $query->where('party', $party);
        }

        if ($constituency = $request->get('constituency')) {
            $query->where('constituency', $constituency);
        }

        $candidates = $query->orderBy('name')->get();
        $parties = Candidate::distinct()->pluck('party');
        $constituencies = Candidate::distinct()->pluck('constituency');

        if ($request->get('export') === 'csv') {
            return $this->exportCandidatesToCsv($candidates);
        }

        return view('admin.reports.candidates', compact('candidates', 'parties', 'constituencies'));
    }

    private function exportUsersToCsv($users)
    {
        $filename = 'user_report_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Name', 'Email', 'Roles', 'Status', 'Created At']);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $user->getRoleNames()->implode(', '),
                    $user->status,
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportElectionsToCsv($polls)
    {
        $filename = 'election_report_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($polls) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Poll Title', 'Description', 'Candidates', 'Total Votes', 'Start Date', 'End Date', 'Created By']);

            foreach ($polls as $poll) {
                fputcsv($file, [
                    $poll->title,
                    $poll->description,
                    $poll->candidates->pluck('name')->implode(', '),
                    $poll->votes_count,
                    $poll->start_date->format('Y-m-d'),
                    $poll->end_date->format('Y-m-d'),
                    $poll->creator->name ?? 'Unknown'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportCandidatesToCsv($candidates)
    {
        $filename = 'candidate_report_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($candidates) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Name', 'Party', 'Constituency', 'Position', 'Polls', 'Total Votes', 'Created At']);

            foreach ($candidates as $candidate) {
                fputcsv($file, [
                    $candidate->name,
                    $candidate->party,
                    $candidate->constituency,
                    $candidate->position,
                    $candidate->polls->count(),
                    $candidate->votes->count(),
                    $candidate->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
