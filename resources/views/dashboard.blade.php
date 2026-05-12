<x-layouts.app>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-8">
        @foreach ([
            ['label' => 'Total Users', 'value' => '1,024', 'change' => '+12%', 'up' => true],
            ['label' => 'Active Sessions', 'value' => '48', 'change' => '+3%', 'up' => true],
            ['label' => 'Requests Today', 'value' => '8,291', 'change' => '-2%', 'up' => false],
        ] as $stat)
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5">
            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $stat['label'] }}</p>
            <p class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stat['value'] }}</p>
            <p class="mt-1 text-xs {{ $stat['up'] ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                {{ $stat['change'] }} from last week
            </p>
        </div>
        @endforeach
    </div>

    <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6">
        <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-1">You're logged in!</h2>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">Welcome back, {{ Auth::user()->name }}. Your application is running smoothly.</p>
    </div>
</x-layouts.app>
