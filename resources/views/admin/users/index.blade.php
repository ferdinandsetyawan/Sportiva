<x-app-layout :title="__('users.title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('users.title') }}</h1>
                <p class="text-sm sp-muted">{{ __('users.subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="sp-btn sp-btn-primary">
                {{ __('users.actions.add') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        {{-- Active / Archived tabs --}}
        <nav class="flex flex-wrap gap-2 border-b sp-divider pb-3" aria-label="User status filter">
            <a
                href="{{ route('admin.users.index', ['status' => 'active']) }}"
                class="sp-btn {{ $status === 'active' ? 'sp-btn-primary' : 'sp-btn-secondary' }}"
                @if ($status === 'active') aria-current="page" @endif
            >
                {{ __('users.tabs.active', ['count' => $activeCount]) }}
            </a>
            <a
                href="{{ route('admin.users.index', ['status' => 'archived']) }}"
                class="sp-btn {{ $status === 'archived' ? 'sp-btn-primary' : 'sp-btn-secondary' }}"
                @if ($status === 'archived') aria-current="page" @endif
            >
                {{ __('users.tabs.archived', ['count' => $archivedCount]) }}
            </a>
        </nav>

        {{-- Search & role filter --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="sp-card p-4">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-6">
                    <label for="search" class="sp-label">{{ __('users.filters.search_label') }}</label>
                    <input
                        id="search"
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="{{ __('users.filters.search_placeholder') }}"
                        class="sp-input"
                    >
                </div>

                <div class="md:col-span-3">
                    <label for="role-filter" class="sp-label">{{ __('users.filters.role_label') }}</label>
                    <select id="role-filter" name="role" class="sp-input">
                        <option value="all" @selected($role === 'all')>{{ __('users.filters.all_roles') }}</option>
                        @foreach (\App\Models\User::ROLES as $roleOption)
                            <option value="{{ $roleOption }}" @selected($role === $roleOption)>
                                {{ __('sportiva.roles.' . $roleOption) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex flex-wrap gap-2">
                    <button type="submit" class="sp-btn sp-btn-primary flex-1">
                        {{ __('sportiva.actions.filter') }}
                    </button>
                    @if ($hasFilters)
                        <a href="{{ route('admin.users.index', ['status' => $status]) }}" class="sp-btn sp-btn-secondary">
                            {{ __('sportiva.actions.reset_filters') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Data list or explicit empty state --}}
        @if ($users->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                @if ($hasFilters)
                    <h2 class="text-base font-bold">{{ __('users.empty.no_match_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('users.empty.no_match_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.users.index', ['status' => $status]) }}" class="sp-btn sp-btn-secondary">
                            {{ __('sportiva.actions.reset_filters') }}
                        </a>
                    </div>
                @elseif ($status === 'archived')
                    <h2 class="text-base font-bold">{{ __('users.empty.no_archived_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('users.empty.no_archived_desc') }}</p>
                @else
                    <h2 class="text-base font-bold">{{ __('users.empty.no_active_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('users.empty.no_active_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.users.create') }}" class="sp-btn sp-btn-primary">
                            {{ __('users.actions.add') }}
                        </a>
                    </div>
                @endif
            </section>
        @else
            {{-- Desktop table --}}
            <div class="hidden md:block sp-card overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b sp-divider bg-[var(--surface-subtle)]">
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('users.fields.name') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('users.fields.phone') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('users.fields.role') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">
                                {{ $status === 'archived' ? __('users.fields.deleted_at') : __('users.fields.created_at') }}
                            </th>
                            <th scope="col" class="px-4 py-3 font-semibold text-right">{{ __('users.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y sp-divider">
                        @foreach ($users as $item)
                            @php $isCurrentUser = $item->id === auth()->id(); @endphp
                            <tr>
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-semibold">{{ $item->name }}</span>
                                        @if ($isCurrentUser)
                                            <span class="sp-badge">{{ __('users.hints.you_badge') }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs sp-muted">{{ $item->email }}</div>
                                </td>
                                <td class="px-4 py-3.5 align-middle tabular-nums">
                                    {{ $item->phone ?: __('users.hints.phone_empty') }}
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <x-role-badge :role="$item->role" />
                                </td>
                                <td class="px-4 py-3.5 align-middle text-xs sp-muted tabular-nums">
                                    {{ ($status === 'archived' ? $item->deleted_at : $item->created_at)?->format('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3.5 align-middle text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($status === 'archived')
                                            <form method="POST" action="{{ route('admin.users.restore', $item->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="sp-btn sp-btn-primary text-xs px-3">
                                                    {{ __('users.actions.restore') }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.users.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                                {{ __('users.actions.edit') }}
                                            </a>
                                            @if ($isCurrentUser)
                                                <button type="button" disabled class="sp-btn sp-btn-secondary text-xs px-3">
                                                    {{ __('users.actions.delete') }}
                                                </button>
                                            @else
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.users.destroy', $item) }}"
                                                    data-confirm-title="{{ __('users.confirm_delete.title') }}"
                                                    data-confirm-text="{{ __('users.confirm_delete.text', ['name' => $item->name, 'email' => $item->email]) }}"
                                                    data-confirm-button="{{ __('users.confirm_delete.confirm_button') }}"
                                                    data-cancel-button="{{ __('users.confirm_delete.cancel_button') }}"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3">
                                                        {{ __('users.actions.delete') }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile card list to avoid horizontal overflow --}}
            <div class="md:hidden space-y-3">
                @foreach ($users as $item)
                    @php $isCurrentUser = $item->id === auth()->id(); @endphp
                    <article class="sp-card p-4 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-semibold text-base">{{ $item->name }}</h2>
                                    @if ($isCurrentUser)
                                        <span class="sp-badge">{{ __('users.hints.you_badge') }}</span>
                                    @endif
                                </div>
                                <p class="text-xs sp-muted break-all">{{ $item->email }}</p>
                            </div>
                            <x-role-badge :role="$item->role" />
                        </div>

                        <dl class="text-xs sp-muted space-y-1">
                            <div>
                                <dt class="inline font-semibold">{{ __('users.fields.phone') }}:</dt>
                                <dd class="inline">{{ $item->phone ?: __('users.hints.phone_empty') }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">
                                    {{ $status === 'archived' ? __('users.fields.deleted_at') : __('users.fields.created_at') }}:
                                </dt>
                                <dd class="inline tabular-nums">
                                    {{ ($status === 'archived' ? $item->deleted_at : $item->created_at)?->format('d M Y, H:i') }}
                                </dd>
                            </div>
                        </dl>

                        <div class="pt-2 border-t sp-divider flex flex-wrap gap-2">
                            @if ($status === 'archived')
                                <form method="POST" action="{{ route('admin.users.restore', $item->id) }}" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="sp-btn sp-btn-primary w-full">
                                        {{ __('users.actions.restore') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.users.edit', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                    {{ __('users.actions.edit') }}
                                </a>
                                @if ($isCurrentUser)
                                    <button type="button" disabled class="sp-btn sp-btn-secondary flex-1">
                                        {{ __('users.actions.delete') }}
                                    </button>
                                @else
                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.destroy', $item) }}"
                                        class="flex-1"
                                        data-confirm-title="{{ __('users.confirm_delete.title') }}"
                                        data-confirm-text="{{ __('users.confirm_delete.text', ['name' => $item->name, 'email' => $item->email]) }}"
                                        data-confirm-button="{{ __('users.confirm_delete.confirm_button') }}"
                                        data-cancel-button="{{ __('users.confirm_delete.cancel_button') }}"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="sp-btn sp-btn-danger-outline w-full">
                                            {{ __('users.actions.delete') }}
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($users->hasPages())
                <div class="pt-2">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
