@extends('layouts.admin')

@section('title', 'Administrators')
@section('header', 'Administrators')
@section('subheader', 'View and remove administrator accounts')

@section('content')
    <div class="space-y-6">
        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Administrator accounts</h2>
                    <p class="text-xs text-slate-500">{{ $administrators->count() }} {{ \Illuminate\Support\Str::plural('administrator', $administrators->count()) }} with access to this console</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-mist-100">
                    <thead class="bg-mist-50/70">
                        <tr>
                            <th class="table-th">Administrator</th>
                            <th class="table-th">Joined</th>
                            <th class="table-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-mist-100">
                        @foreach ($administrators as $admin)
                            <tr class="transition hover:bg-mist-50/60">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 text-xs font-extrabold text-white">{{ $admin->initials }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-navy-900">{{ $admin->name }}</p>
                                            <p class="truncate text-xs text-slate-400">{{ $admin->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td whitespace-nowrap">
                                    <span class="block font-semibold text-navy-900">{{ $admin->created_at?->format('j M Y') }}</span>
                                    <span class="block text-xs text-slate-400">{{ $admin->created_at?->diffForHumans() }}</span>
                                </td>
                                <td class="table-td">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @if ($admin->id === $currentAdminId)
                                            <span class="badge bg-brand-50 text-brand-700 ring-brand-100">Signed in</span>
                                        @elseif ($administrators->count() <= 1)
                                            <span class="badge bg-slate-50 text-slate-600 ring-slate-200">Last admin</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.administrators.destroy', $admin) }}" data-confirm="Permanently delete administrator {{ $admin->name }} ({{ $admin->email }})? They will lose access to this console immediately. This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-soft-danger btn-sm">
                                                    @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <p class="text-xs text-slate-500">You cannot delete the account you are currently signed in with, and at least one administrator must always remain.</p>
    </div>
@endsection
