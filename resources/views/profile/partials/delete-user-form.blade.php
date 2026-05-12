<section x-data="{ confirmingDeletion: false }">
    <header class="mb-6">
        <h2 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">Delete account</h2>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
    </header>

    <button @click="confirmingDeletion = true"
        class="rounded-lg border border-red-200 dark:border-red-800 px-4 py-2 text-sm font-medium text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
        Delete account
    </button>

    <!-- Confirmation Modal -->
    <div x-show="confirmingDeletion" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" @click="confirmingDeletion = false"></div>
        <div class="relative w-full max-w-sm rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-lg">
            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100 mb-2">Are you sure you want to delete your account?</h3>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6">This action cannot be undone. Please enter your password to confirm.</p>

            <form method="post" action="{{ route('profile.destroy') }}" class="flex flex-col gap-4">
                @csrf
                @method('delete')

                <div class="flex flex-col gap-1.5">
                    <label for="password_delete" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Password</label>
                    <input type="password" id="password_delete" name="password" placeholder="Enter your password"
                        class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100 shadow-xs focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-zinc-100 focus:border-transparent transition-shadow">
                    @error('password', 'userDeletion')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                        Delete account
                    </button>
                    <button type="button" @click="confirmingDeletion = false"
                        class="flex-1 rounded-lg border border-zinc-200 dark:border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 focus:outline-none transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
