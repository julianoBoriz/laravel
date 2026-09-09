<x-layout>
    <main class="py-10">
        <h1 class="text-center text-3xl font-bold">
            Login
        </h1>
        <section class="mt-4">
            <form action="/login" method="post" class="flex flex-col items-center gap-1">
                @csrf
                <input type="email" name="email" id="email" placeholder="fulano@email.com"
                    class="bg-white p-2 border-2 border-b-4 border-r-4">
                    <br>
                <input type="password" name="senha" id="senha" placeholder="*******"
                    class="bg-white p-2 border-2 border-b-4 border-r-4">
                    <br>
                <button type="submit" class="bg-orange-400 border-2 border-b-4 border-r-4 p-2">Entrar</button>
            </form>
        </section>
    </main>
</x-layout>
