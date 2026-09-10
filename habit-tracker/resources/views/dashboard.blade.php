<x-layout>
    <main class="py-10">
        <h1 class="text-center">
            Dashboard
        </h1>
        @auth
            <p>Take Your Time, {{ auth()->user()->name }}!</p>

        @endauth
    </main>
</x-layout>
