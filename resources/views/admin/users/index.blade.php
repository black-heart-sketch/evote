@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Users') }}
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
                        <div>
                            <label for="q" class="block text-xs text-gray-600">{{ __('Search') }}</label>
                            <input id="q" name="q" value="{{ request('q') }}" class="mt-1 rounded border-gray-300 text-sm" placeholder="{{ __('Name or email') }}" />
                        </div>
                        <div>
                            <label for="status" class="block text-xs text-gray-600">{{ __('Status') }}</label>
                            <select id="status" name="status" class="mt-1 rounded border-gray-300 text-sm">
                                <option value="">{{ __('Any') }}</option>
                                @foreach (['active', 'suspended', 'blocked'] as $s)
                                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ __(ucfirst($s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white rounded text-sm">{{ __('Filter') }}</button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr class="text-gray-600">
                                    <th class="px-3 py-2">{{ __('Name') }}</th>
                                    <th class="px-3 py-2">{{ __('Email') }}</th>
                                    <th class="px-3 py-2">{{ __('Role') }}</th>
                                    <th class="px-3 py-2">{{ __('Status') }}</th>
                                    <th class="px-3 py-2">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr class="border-t">
                                        <td class="px-3 py-2">{{ $user->name }}</td>
                                        <td class="px-3 py-2">{{ $user->email }}</td>
                                        <td class="px-3 py-2">
                                            <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="rounded border-gray-300 text-sm">
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>{{ __($role->name) }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="px-2 py-1 text-xs rounded bg-gray-800 text-white">{{ __('Save') }}</button>
                                            </form>
                                        </td>
                                        <td class="px-3 py-2">
                                            <form action="{{ route('admin.users.updateStatus', $user) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="rounded border-gray-300 text-sm">
                                                    @foreach (['active','suspended','blocked'] as $s)
                                                        <option value="{{ $s }}" @selected($user->status === $s)>{{ __(ucfirst($s)) }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="px-2 py-1 text-xs rounded bg-gray-800 text-white">{{ __('Save') }}</button>
                                            </form>
                                        </td>
                                        <td class="px-3 py-2">
                                            <!-- Placeholder for future actions -->
                                            <span class="text-xs text-gray-500">—</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-6 text-center text-gray-500">{{ __('No users found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $users->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
