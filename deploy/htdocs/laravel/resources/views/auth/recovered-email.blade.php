<x-guest-layout>
    <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Email verified</h1>
    <p class="mt-2 mb-4 text-sm text-gray-600 dark:text-gray-400">Your account email address is:</p>
    <p class="mb-5 break-all rounded-lg border border-violet-300 bg-violet-50 px-4 py-3 font-semibold text-violet-900 dark:border-violet-900 dark:bg-violet-950 dark:text-violet-200">{{ $email }}</p>
    <a class="text-violet-600 hover:underline" href="{{ route('login') }}">Return to sign in</a>
</x-guest-layout>
