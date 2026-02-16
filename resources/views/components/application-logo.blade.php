<x-guest-layout>
    <!-- Back to Home Button -->
    <div class="mb-4">
        <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            ← Back to Home
        </a>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Gym Naim Logo - Replaced with text -->
    <span class="text-2xl font-bold text-gray-800">Gym</span>
</x-guest-layout>
