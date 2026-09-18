<x-layout>
    <main class="py-10">
        <h1>
            Editar hábito
        </h1>
        <section class="bg-white max-w-150 mx-auto p-10 border-2 mt-4">
            <form action="{{ route('habits.update', $habit->id) }}" method="POST" class="flex flex-col">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-4 mb-2">
                    <label for="name">Nome do Hábito</label>
                    <input type="text" name="name" id="name" placeholder="Insira o nome do hábito"
                        class="bg-white p-2 border-2 border-b-4 border-r-4 text-black @error('name')border-red-500 @enderror" value="{{ $habit->name }}">
                    @error('name')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <button type="submit" class="bg-white border-2 p-2">
                    Enviar
                </button>
            </form>
        </section>
    </main>
</x-layout>
