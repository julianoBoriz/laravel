<header class="bg-red-800 border-b-2 flex items-center justify-between p-4">
    <div id="logo">
        logo
    </div>
    <div id="github">
        github
        @auth
        <form action="{{ route('auth.logout') }}" method="post" class="inline">
            @csrf
            <button type="submit" class="bg-black text-white hover:bg-white hover:text-black p-2 border-white hover:border-black border-2 border-b-4 border-r-4 hover:border-b-6 hover:border-r-6 outline-1 outline-black hover:outline-white font-bold -rotate-9 hover:skew-3 transition">Sair</button>
            </form>
        @endauth
        @guest
        <form action="{{ route('auth.login') }}" method="GET" class="inline">
            @csrf
            <button href="/login" class="bg-black text-white hover:bg-white hover:text-black p-2 border-white hover:border-black border-2 border-b-4 border-r-4 hover:border-b-6 hover:border-r-6 outline-1 outline-black hover:outline-white font-bold -rotate-9 hover:skew-3 transition">Login</button>
            </form>
        @endguest
    </div>
</header>
