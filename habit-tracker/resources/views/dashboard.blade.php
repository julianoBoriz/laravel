<x-layout>
    <main class="py-10 px-4 min-h-[calc(100vh-138px)]">

        <x-navbar />

        

        @session('sucess')
            <p class="bg-purple-500 border-2 border-purple-300 px-2 block mt-4 w-50">
                SUCESSO
                {{ session('success') }}
            </p>
        @endsession

        <div>
            <h2 class="text-xl mt-8 mb-2">
                {{ date('d/m/Y') }}
            </h2>
            <ul class="flex flex-col gap-2">
                @forelse ($habits as $item)
                    <li class="habit-p5-btn p-2 bg-[#FFDAAC]">
                        <div class="flex gap-2 items-center">
                            <input type="checkbox" class="w-6 h-6" {{ $item->is_completed ? 'checked' : '' }} disabled />
                            <p class="font-bold text-lg">
                                {{ $item->name }}
                            </p>

                            
                        </div>

                    </li>
                @empty
                    <p>
                        Você ainda não tem nenhum hábito!1!!!!111!!!!11!
                    </p>
                    <a href="/habito/cadastrar"
                        class="bg-black text-white hover:bg-white hover:text-black p-2 pl-5 border-white hover:border-black border-2 border-b-4 border-r-4 hover:border-b-6 hover:border-r-6 outline-1 outline-black hover:outline-white font-bold -rotate-5 hover:skew-3 w-80 transition">Cadastrar
                        novo hábito</a>
                @endempty
            
        </ul>

    </div>

</main>
</x-layout>

<form action="{{ route('habits.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('habits.edit', $item->id) }}"
                                class="habit-p5-btn-crud p-2 -rotate-9 hover:skew-3 transition cursor-pointer">
                                <x-icons.edit />
                            </a>
                                <button class="habit-p5-btn-crud p-2 -rotate-9 hover:skew-3 transition cursor-pointer">
                                    <x-icons.trash />
                                </button>
                            </form>