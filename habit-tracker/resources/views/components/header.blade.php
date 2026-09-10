<header class="bg-red-800 border-b-2 flex items-center justify-between p-4">
    <div id="logo">
        logo
    </div>
    <div id="github">
        github
        @auth
        <form action="/logout" method="post">
            @csrf
            <button type="submit" class="bg-black text-white hover:bg-white hover:text-black p-2 border-white hover:border-black border-2 border-b-6 border-r-6 hover:border-b-4 hover:border-r-4 outline-2 outline-black font-bold -rotate-6">Sair</button>
            </form>
        @endauth
        @guest
        <form action="/login" method="GET">
            @csrf
            <button href="/login" class="bg-black text-white hover:bg-white hover:text-black p-2 border-white hover:border-black border-2 border-b-6 border-r-6 hover:border-b-4 hover:border-r-4 outline-2 outline-black font-bold -rotate-6">Login</button>
            </form>
        @endguest
    </div>
</header>
