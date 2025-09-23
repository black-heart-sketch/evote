@props(['stats'])

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-emerald-700">Overview</h3>
                    <p class="text-sm text-gray-500">Key stats across users, candidates, polls and votes.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Users</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $stats['total_users'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Candidates</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $stats['total_candidates'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Polls</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $stats['total_polls'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Votes</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $stats['total_votes'] ?? 0 }}</div>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-medium text-emerald-700">Quick actions</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('admin.users.index') }}" class="block rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                            <div class="font-medium">Manage Users</div>
                            <div class="text-sm text-gray-500">Create, edit, assign roles, suspend or block accounts</div>
                        </a>
                        <a href="{{ route('admin.candidates.index') }}" class="block rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                            <div class="font-medium">Candidate Management</div>
                            <div class="text-sm text-gray-500">View and manage candidate profiles and statistics</div>
                        </a>
                        <a href="#" class="block rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                            <div class="font-medium">Polls</div>
                            <div class="text-sm text-gray-500">Create and manage polls, link candidates</div>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="block rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                            <div class="font-medium">Reports</div>
                            <div class="text-sm text-gray-500">Download CSV/Excel for audits and summaries</div>
                        </a>
                        <a href="#" class="block rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                            <div class="font-medium">Audit Logs</div>
                            <div class="text-sm text-gray-500">Review recent system activities</div>
                        </a>
                    </div>
                </div>

                <div class="mt-8">
                    <p class="text-xs text-gray-500">Admin Dashboard - Only Admins can see this.</p>
                </div>
            </div>
        </div>
    </div>
</div>
