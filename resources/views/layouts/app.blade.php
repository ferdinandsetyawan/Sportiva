@php
    $user = auth()->user();
    $navGroups = $user ? config('sportiva_nav.navigation.' . $user->role, []) : [];
    $currentModule = request()->route('module');
    $pageTitle = $title ? $title . ' - ' . __('sportiva.app_name') : __('sportiva.app_name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="antialiased sp-surface-page"
    x-data="{
        mobileNavOpen: false,
        openNav() {
            this.mobileNavOpen = true;
            this.$nextTick(() => this.$refs.closeMobileNav?.focus());
        },
        closeNav() {
            this.mobileNavOpen = false;
            this.$nextTick(() => this.$refs.openMobileNav?.focus());
        }
    }"
    @keydown.escape.window="if (mobileNavOpen) closeNav()"
>
    <a href="#main-content" class="skip-link">{{ __('sportiva.skip_to_content') }}</a>

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Desktop sidebar --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 border-r sp-divider bg-[var(--surface-card)]" aria-label="Sidebar navigation">
            <div class="px-5 py-4 border-b sp-divider flex items-center justify-between">
                <x-sportiva-brand :href="route($user->dashboardRouteName())" />
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Primary navigation">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="px-3 mb-1.5 text-xs font-semibold sp-muted">
                            {{ __($group['group_key']) }}
                        </p>
                        <ul class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = isset($item['active'])
                                        ? request()->routeIs($item['active'])
                                        : (isset($item['active_module']) && $currentModule === $item['active_module']);
                                    $href = route($item['route'], $item['params'] ?? []);
                                @endphp
                                <li>
                                    <a
                                        href="{{ $href }}"
                                        class="sp-nav-item {{ $isActive ? 'sp-nav-item-active' : '' }}"
                                        @if ($isActive) aria-current="page" @endif
                                    >
                                        <span>{{ __($item['label_key']) }}</span>
                                        @if (! empty($item['coming_soon']))
                                            <span class="sp-badge text-[11px]">{{ __('sportiva.coming_soon') }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="p-4 border-t sp-divider space-y-3">
                <div class="text-sm">
                    <p class="font-semibold truncate">{{ $user->name }}</p>
                    <p class="text-xs sp-muted truncate">{{ $user->email }}</p>
                    <div class="mt-2">
                        <x-role-badge :role="$user->role" />
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sp-btn sp-btn-secondary w-full text-sm">
                        {{ __('sportiva.nav.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile drawer --}}
        <div
            x-show="mobileNavOpen"
            x-cloak
            class="fixed inset-0 z-50 lg:hidden flex"
            role="dialog"
            aria-modal="true"
            aria-label="{{ __('sportiva.nav.open_menu') }}"
            id="mobile-sidebar"
        >
            <div class="fixed inset-0 bg-black/50" @click="closeNav()" aria-hidden="true"></div>
            <div class="relative z-10 w-72 max-w-[85vw] bg-[var(--surface-card)] border-r sp-divider flex flex-col h-full">
                <div class="px-4 py-3 border-b sp-divider flex items-center justify-between">
                    <x-sportiva-brand :href="route($user->dashboardRouteName())" />
                    <button
                        type="button"
                        x-ref="closeMobileNav"
                        @click="closeNav()"
                        aria-label="{{ __('sportiva.nav.close_menu') }}"
                        class="sp-btn sp-btn-secondary px-3 text-sm"
                    >
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">{{ __('sportiva.nav.close_menu') }}</span>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Mobile navigation">
                    @foreach ($navGroups as $group)
                        <div>
                            <p class="px-3 mb-1.5 text-xs font-semibold sp-muted">
                                {{ __($group['group_key']) }}
                            </p>
                            <ul class="space-y-1">
                                @foreach ($group['items'] as $item)
                                    @php
                                        $isActive = isset($item['active'])
                                            ? request()->routeIs($item['active'])
                                            : (isset($item['active_module']) && $currentModule === $item['active_module']);
                                        $href = route($item['route'], $item['params'] ?? []);
                                    @endphp
                                    <li>
                                        <a
                                            href="{{ $href }}"
                                            @click="mobileNavOpen = false"
                                            class="sp-nav-item {{ $isActive ? 'sp-nav-item-active' : '' }}"
                                            @if ($isActive) aria-current="page" @endif
                                        >
                                            <span>{{ __($item['label_key']) }}</span>
                                            @if (! empty($item['coming_soon']))
                                                <span class="sp-badge text-[11px]">{{ __('sportiva.coming_soon') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>

                <div class="p-4 border-t sp-divider space-y-3">
                    <div class="text-sm">
                        <p class="font-semibold truncate">{{ $user->name }}</p>
                        <p class="text-xs sp-muted truncate">{{ $user->email }}</p>
                        <div class="mt-2">
                            <x-role-badge :role="$user->role" />
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sp-btn sp-btn-secondary w-full text-sm">
                            {{ __('sportiva.nav.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right column: header, main, footer --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="border-b sp-divider bg-[var(--surface-card)]">
                <div class="px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            x-ref="openMobileNav"
                            @click="openNav()"
                            :aria-expanded="mobileNavOpen.toString()"
                            aria-controls="mobile-sidebar"
                            aria-label="{{ __('sportiva.nav.open_menu') }}"
                            class="lg:hidden sp-btn sp-btn-secondary px-3 text-sm"
                        >
                            <span aria-hidden="true">&#9776;</span>
                            <span>Menu</span>
                        </button>

                        <div class="lg:hidden">
                            <x-sportiva-brand :href="route($user->dashboardRouteName())" />
                        </div>

                        <p class="hidden lg:block text-sm sp-muted truncate">
                            {{ __('sportiva.roles.' . $user->role) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <x-locale-switcher />
                        <x-theme-toggle />
                    </div>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 px-4 sm:px-6 py-6 max-w-6xl w-full mx-auto">
                <x-toast-bridge />

                @isset($header)
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>

            <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-3 text-xs sp-muted flex flex-wrap items-center justify-between gap-2">
                <span>{{ __('sportiva.app_name') }}</span>
                <span>{{ __('sportiva.draft_notice') }}</span>
            </footer>
        </div>
    </div>
</body>
</html>
