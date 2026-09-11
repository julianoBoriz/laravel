<x-layout>
    <main class="py-10">

        <section class="bg-black text-white outline-2 outline-white max-w-[600px] mx-auto p-10 border-2 mt-4">
            <h1 class="font-bold text-3xl">
                Login
            </h1>
            <p>Insira seus dados... <strong><i>Take Your Time</i></strong></p>
            <form action="/login" method="post" class="flex flex-col gap-1">
                @csrf
                <div class="flex flex-col gap-4 mb-4">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="fulano@email.com"
                        class="bg-white p-2 border-2 border-b-4 border-r-4">
                        <p class="bg-red-500 text-white p-2 mt-2">
                            ERRO
                        </p>
                </div>
                <div class="flex flex-col gap-4 mb-4">
                    <label for="password">Senha</label>
                    <input type="password" name="password" id="password" placeholder="*******"
                        class="bg-white p-2 border-2 border-b-4 border-r-4">
                </div>
                <button type="submit"
                    class="bg-red-600 text-white border-black border-2 border-b-4 border-r-4 p-2">Login</button>
            </form>
        </section>
    </main>
</x-layout>
