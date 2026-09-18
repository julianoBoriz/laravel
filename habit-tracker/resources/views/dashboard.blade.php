<x-layout>
    <main class="py-10">
        <h1 class="text-center">
            Dashboard
        </h1>
        @auth
            <p>Take Your Time, {{ auth()->user()->name }}!</p>
            <a href="{{ route('habits.create') }}" class="p-2 border-2 bg-white font-bold w-auto">
                Criar novo hábito!
            </a>

            @session('sucess')
                <p class="bg-purple-500 border-2 border-purple-300 px-2 block mt-4 w-50">
                    SUCESSO
                    {{ session('success') }}
                </p>
            @endsession

            <div>
                <h2 class="text-xl mt-4">
                    Listagem de hábitos
                </h2>
                <ul class="flex flex-col gap-2">
                    @forelse ($habits as $item)
                        <li class="pl-4">
                            <div class="flex gap-2 items-center">
                                <p class="font-bold text-xl">
                                    - {{ $item->name }}
                                </p>

                                <p>
                                    [{{ $item->habitLogs->count() }}]
                                </p>
                                <p class="font-light text-md">
                                    ({{ $item->created_at->format('d-m-Y') }})
                                </p>
                                <a href="{{ route('habits.edit', $item->id) }}" class="bg-black text-white p-2 border-white  border-2 border-b-4 border-r-4 hover:border-b-6 hover:border-r-6 outline-1 outline-black font-bold -rotate-9 hover:skew-3 transition cursor-pointer">
                                    <x-icons.edit />
                                </a>
                                <form action="{{ route('habits.destroy', $item ) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="bg-black text-white p-2 border-white  border-2 border-b-4 border-r-4 hover:border-b-6 hover:border-r-6 outline-1 outline-black font-bold -rotate-9 hover:skew-3 transition cursor-pointer">
                                        <x-icons.trash />
                                    </button>
                                </form>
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
                @endforelse
            </ul>

        </div>

    </main>
</x-layout>
