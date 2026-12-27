<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') — Track My Phone Admin</title>
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-50">
    <a href="#main-content" class="sr-only z-[60] rounded-lg bg-white px-4 py-2 text-sm font-bold text-navy-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    @php($admin = auth('admin')->user())

    <div class="min-h-screen lg:flex">
        <div class="fixed inset-0 z-30 hidden bg-navy-950/60 backdrop-blur-sm lg:hidden" data-drawer-backdrop="admin-sidebar"></div>

        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col overflow-y-auto bg-navy-950 bg-grid-light text-white shadow-2xl transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:self-start lg:shadow-none">
            <div class="flex items-center justify-between gap-3 px-5 pb-5 pt-6">
                @include('partials.brand', ['size' => 'h-9 w-9'])
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white lg:hidden" data-drawer-close="admin-sidebar" aria-label="Close menu">
                    @include('partials.icon', ['name' => 'x-mark', 'class' => 'h-5 w-5'])
                </button>
            </div>

            <div class="mx-5 flex items-center gap-3 rounded-2xl border border-brand-400/20 bg-brand-500/10 p-3.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 text-sm font-extrabold text-white shadow-lg shadow-brand-500/25">{{ $admin?->initials ?? 'A' }}</span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold text-white">{{ $admin?->name ?? 'Administrator' }}</span>
                    <span class="block truncate text-[10px] font-extrabold uppercase tracking-[0.16em] text-brand-300">Administrator</span>
                </span>
            </div>

            <nav class="mt-6 flex-1 space-y-1.5 px-4" aria-label="Admin navigation">
                <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Overview</p>

                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'chart-bar', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'users', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Registered Users</span>
                </a>

                <p class="px-3 pb-2 pt-4 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Tracking</p>

                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'document-text', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Phone Reports</span>
                </a>
                <a href="{{ route('admin.sessions.index') }}" class="sidebar-link {{ request()->routeIs('admin.sessions.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'signal', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Tracking Sessions</span>
                </a>
                <a href="{{ route('admin.history.index') }}" class="sidebar-link {{ request()->routeIs('admin.history.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'clock', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Location History</span>
                </a>

                <p class="px-3 pb-2 pt-4 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Configuration</p>

                <a href="{{ route('admin.locations.index') }}" class="sidebar-link {{ request()->routeIs('admin.locations.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Locations</span>
                </a>
                <a href="{{ route('admin.administrators.index') }}" class="sidebar-link {{ request()->routeIs('admin.administrators.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Administrators</span>
                </a>
                <a href="{{ route('home') }}" class="sidebar-link">
                    @include('partials.icon', ['name' => 'external', 'class' => 'h-5 w-5 shrink-0'])
                    <span>View Website</span>
                </a>
            </nav>

            <div class="p-4 pt-5">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link w-full border border-white/10 bg-white/5 text-white hover:border-rose-400/30 hover:bg-rose-500/15">
                        @include('partials.icon', ['name' => 'logout', 'class' => 'h-5 w-5 shrink-0'])
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 border-b border-mist-100 bg-white/85 backdrop-blur-xl">
                <div class="flex items-center gap-3 px-4 py-4 sm:px-6 lg:px-8">
                    <button type="button" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-mist-200 bg-white text-navy-900 shadow-sm transition hover:bg-mist-50 lg:hidden" data-drawer-toggle="admin-sidebar" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open menu">
                        @include('partials.icon', ['name' => 'bars-3', 'class' => 'h-5 w-5'])
                    </button>

                    <div class="min-w-0 flex-1">
                        <h1 class="truncate text-lg font-extrabold tracking-tight text-navy-900 sm:text-xl">@yield('header', 'Admin Dashboard')</h1>
                        @hasSection('subheader')
                            <p class="mt-0.5 hidden truncate text-xs text-slate-500 sm:block">@yield('subheader')</p>
                        @endif
                    </div>

                    <span class="hidden items-center gap-2 rounded-full border border-brand-100 bg-brand-50 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-brand-700 sm:inline-flex">
                        @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-4 w-4'])
                        Admin console
                    </span>
                </div>
            </header>

            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="border-t border-mist-100 bg-white/60 px-4 py-4 text-center text-[11px] text-slate-500 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} TRACK MY PHONE &mdash; administrator console. All tracking data shown is sample data.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
