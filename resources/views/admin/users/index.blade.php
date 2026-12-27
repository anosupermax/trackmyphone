@extends('layouts.admin')

@section('title', 'Registered Users')
@section('header', 'Registered Users')
@section('subheader', 'View, activate, deactivate or remove user accounts')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar">
            <div class="min-w-0 flex-1">
                <label for="q" class="label">Search users</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">@include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])</span>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Name, email or phone number" class="input pl-11">
                </div>
            </div>
            <div class="sm:w-44">
                <label for="status" class="label">Account status</label>
                <select id="status" name="status" class="input">
                    <option value="" @selected($status === '')>All statuses</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Deactivated</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-navy">
                    @include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])
                    Filter
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn-white">Reset</a>
                @endif
            </div>
        </form>

        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">User accounts</h2>
                    <p class="text-xs text-slate-500">{{ $users->total() }} {{ \Illuminate\Support\Str::plural('account', $users->total()) }} found</p>
                </div>
            </div>

            @if ($users->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'users', 'class' => 'h-7 w-7'])</span>
                    <h3 class="mt-4 text-base font-extrabold text-navy-900">No users found</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-slate-500">Try adjusting your search terms or status filter.</p>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('admin.users.index') }}" class="btn-white mt-5">Clear filters</a>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">User</th>
                                <th class="table-th">Phone</th>
                                <th class="table-th">Reports</th>
                                <th class="table-th">Status</th>
                                <th class="table-th">Joined</th>
                                <th class="table-th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($users as $user)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-xs font-extrabold text-white">{{ $user->initials }}</span>
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-navy-900">{{ $user->full_name }}</p>
                                                <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-td whitespace-nowrap font-mono text-xs">{{ $user->phone }}</td>
                                    <td class="table-td">
                                        <span class="font-bold text-navy-900">{{ $user->phone_reports_count }}</span>
                                        <span class="text-xs text-slate-400">{{ \Illuminate\Support\Str::plural('report', $user->phone_reports_count) }}</span>
                                    </td>
                                    <td class="table-td">
                                        @if ($user->is_active)
                                            <span class="badge-active"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Active</span>
                                        @else
                                            <span class="badge bg-rose-50 text-rose-700 ring-rose-200"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>Deactivated</span>
                                        @endif
                                    </td>
                                    <td class="table-td whitespace-nowrap">
                                        <span class="block font-semibold text-navy-900">{{ $user->created_at?->format('j M Y') }}</span>
                                        <span class="block text-xs text-slate-400">{{ $user->created_at?->diffForHumans() }}</span>
                                    </td>
                                    <td class="table-td">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" data-confirm="{{ $user->is_active ? 'Deactivate '.$user->full_name.'? They will be signed out and unable to log in.' : 'Activate '.$user->full_name.'? They will be able to log in again.' }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-sm {{ $user->is_active ? 'btn-soft-danger' : 'btn-success' }}">
                                                    @include('partials.icon', ['name' => $user->is_active ? 'pause' : 'play', 'class' => 'h-3.5 w-3.5'])
                                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Permanently delete {{ $user->full_name }} and all {{ $user->phone_reports_count }} of their reports? This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-soft-danger btn-sm">
                                                    @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">{{ $users->links() }}</div>
                @endif
            @endif
        </section>
    </div>
@endsection
