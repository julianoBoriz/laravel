<x-layout>
    <main class="py-10">
        @dd($habits)
        <h1 class="text-center">
            Dashboard
        </h1>
        @auth
            <p>Take Your Time, {{ auth()->user()->name }}!</p>
        <div>
            <h2>
                Listagem de hábitos
            </h2>
            <ul>
                <li>
                    <p>Nome - {{$habits}}</p>
                </li>
            </ul>
        </div>
        @endauth
    </main>
</x-layout>
