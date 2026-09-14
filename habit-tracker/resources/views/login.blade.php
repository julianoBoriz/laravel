<x-layout>
    <main class="py-10">

        <section class="bg-black text-white outline-2 outline-white max-w-150 mx-auto p-10 pb-6 border-2 mt-4">
            <h1 class="font-bold text-3xl">
                Login
            </h1>
            <p>Insira seus dados... <strong><i>Take Your Time</i></strong></p>
            <form action="{{ route('auth.login') }}" method="post" class="flex flex-col gap-1">
                @csrf
                <div class="flex flex-col gap-4 mb-2">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="fulano@email.com"
                        class="bg-white p-2 border-2 border-b-4 border-r-4 text-black @error('email')border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="flex flex-col gap-4 mb-2">
                    <label for="password">Senha</label>
                    <input type="password" name="password" id="password" placeholder="*******"
                        class="bg-white text-black p-2 border-2 border-b-4 border-r-4 @error('password')border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <button type="submit"
                    class="bg-red-600 text-white border-black border-2 border-b-4 border-r-4 p-2">Login</button>
            </form>
            <p class="text-center mt-4">Ainda não tem uma conta?
                <a href="{{ route('site.register') }} " class="underline hover:opacity-50 transition"><strong>Crie uma aqui</strong></a>
            </p>
        </section>
    </main>
</x-layout>
