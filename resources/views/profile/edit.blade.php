<x-layouts.app>
    <x-slot name="header">Settings</x-slot>

    <div class="max-w-2xl">
        <!-- Settings tabs nav -->
        <div class="mb-8 flex gap-1 border-b border-zinc-200 dark:border-zinc-800">
            @foreach ([
                ['label' => 'Profile', 'href' => route('profile.edit'), 'active' => true],
            ] as $tab)
            <a href="{{ $tab['href'] }}"
                class="px-4 py-2.5 text-sm font-medium border-b-2 -mb-px transition-colors
                {{ $tab['active']
                    ? 'border-zinc-900 dark:border-zinc-100 text-zinc-900 dark:text-zinc-100'
                    : 'border-transparent text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                {{ $tab['label'] }}
            </a>
            @endforeach
        </div>

        <!-- Profile info section -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 mb-4">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Password section -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 mb-4">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete account section -->
        <div class="rounded-xl border border-red-200 dark:border-red-900/50 bg-white dark:bg-zinc-900 p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-layouts.app>
