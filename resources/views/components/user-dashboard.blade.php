@props([])

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-emerald-700">Welcome to eVote</h3>
                    <p class="text-sm text-gray-500">Your voting dashboard - cast votes, view polls, and track your activity.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Available Polls</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $polls ?? 0 }}</div>
                        <a href="#" class="text-sm text-emerald-600 hover:text-emerald-800 mt-2 inline-block">View Polls</a>
                    </div>
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Your Votes</div>
                        <div class="mt-1 text-2xl font-semibold">{{ $votes ?? 0 }}</div>
                        <a href="#" class="text-sm text-emerald-600 hover:text-emerald-800 mt-2 inline-block">View History</a>
                    </div>
                    <div class="rounded-lg border border-gray-100 p-4 bg-white">
                        <div class="text-sm text-gray-500">Profile Status</div>
                        <div class="mt-1 text-lg font-semibold text-green-600">Active</div>
                        <a href="{{ route('profile.edit') }}" class="text-sm text-emerald-600 hover:text-emerald-800 mt-2 inline-block">Edit Profile</a>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-medium text-emerald-700">Recent Activity</h3>
                    <div class="mt-3">
                        <p class="text-sm text-gray-500">No recent activity to display.</p>
                        <!-- Placeholder for future activity feed -->
                    </div>
                </div>

                <div class="mt-8">
                    <p class="text-xs text-gray-500">User Dashboard - Accessible to all authenticated users.</p>
                </div>
            </div>
        </div>
    </div>
</div>
