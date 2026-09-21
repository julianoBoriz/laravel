<header class="bg-red-800 border-b-2 flex items-center justify-between p-4">
    <a href="{{ route('habits.index') }}" id="logo" class="habit-p5-btn bg-habit-red p-1">
        HT
    </a>
    <div id="github">
        github
        @auth
            <form action="{{ route('auth.logout') }}" method="post" class="inline">
                @csrf
                <button type="submit"
                    class="habit-p5-btn bg-black hover:bg-white p-2 -rotate-9 hover:skew-3 transition">Sair</button>
            </form>
        @endauth
        @guest
            <div class="flex gap-2">
                <a href="{{ route('site.login') }}"
                    class="habit-p5-btn bg-black hover:bg-white p-2 -rotate-9 hover:skew-3 transition">Login</a>
                <a href="{{ route('site.register') }}"
                    class="habit-p5-btn bg-black hover:bg-white p-2 -rotate-9 hover:skew-3 transition">Cadastrar</a>
            </div>


        @endguest
    </div>
</header>
