<header class="sticky top-0 z-50 border-b border-white/10 bg-navy-950/90 text-white backdrop-blur-xl">
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        @include('partials.brand')

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary navigation">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
            <a href="{{ route('about') }}" class="nav-link">About</a>
            <a href="{{ route('start-tracking') }}" class="nav-link">Start Tracking</a>
            <a href="{{ route('track') }}" class="nav-link">Track a Report</a>
            <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
            <a href="{{ route('contact') }}" class="nav-link">Contact</a>
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary btn-sm">
                    Dashboard
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Log in</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Create account</a>
            @endauth
        </div>

        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white transition hover:bg-white/10 lg:hidden" data-menu-toggle="public-mobile-nav" aria-controls="public-mobile-nav" aria-expanded="false" aria-label="Toggle navigation menu">
            @include('partials.icon', ['name' => 'bars-3', 'class' => 'h-5 w-5'])
        </button>
    </div>

    <div id="public-mobile-nav" class="hidden border-t border-white/10 bg-navy-950 lg:hidden">
        <nav class="mx-auto grid max-w-7xl gap-1 px-4 py-4 sm:px-6" aria-label="Mobile navigation">
            <a href="{{ route('home') }}" class="mobile-link">Home @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <a href="{{ route('about') }}" class="mobile-link">About @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <a href="{{ route('start-tracking') }}" class="mobile-link">Start Tracking @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <a href="{{ route('track') }}" class="mobile-link">Track a Report @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <a href="{{ route('faq') }}" class="mobile-link">FAQ @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <a href="{{ route('contact') }}" class="mobile-link">Contact @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 text-slate-500'])</a>
            <div class="mt-3 grid gap-2 border-t border-white/10 pt-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Go to dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline-light">Log in</a>
                    <a href="{{ route('register') }}" class="btn-primary">Create account</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
