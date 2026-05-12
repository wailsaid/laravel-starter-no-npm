<x-layouts.auth>

    <!-- Header -->
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Log in to your account</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Enter your email and password below to log in</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 p-3 text-sm text-green-700 dark:text-green-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

        <!-- Email -->
        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Email address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 dark:placeholder-zinc-500 shadow-xs focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-zinc-100 focus:border-transparent transition-shadow"
                placeholder="email@example.com">
            @error('email')
                <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between">
                <label for="password" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                        Forgot your password?
                    </a>
                @endif
            </div>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 dark:placeholder-zinc-500 shadow-xs focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-zinc-100 focus:border-transparent transition-shadow"
                placeholder="••••••••">
            @error('password')
                <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember me -->
        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember_me" name="remember"
                class="h-4 w-4 rounded border-zinc-300 dark:border-zinc-600 text-zinc-900 dark:text-zinc-100 bg-white dark:bg-zinc-800 focus:ring-zinc-900 dark:focus:ring-zinc-100 focus:ring-offset-0">
            <label for="remember_me" class="text-sm text-zinc-600 dark:text-zinc-400">Remember me</label>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="w-full rounded-lg bg-zinc-900 dark:bg-white px-4 py-2.5 text-sm font-medium text-white dark:text-zinc-900 hover:bg-zinc-700 dark:hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-zinc-100 focus:ring-offset-2 transition-colors">
            Log in
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-zinc-900 dark:text-zinc-100 hover:underline">Sign up</a>
            </p>
        @endif
    </form>

</x-layouts.auth>
