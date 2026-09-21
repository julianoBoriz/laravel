<div>
<nav>
            <ul class="flex gap-4 items-center">
                <li>
                    <a href="{{ route('habits.index') }}" class=" {{ Route::is("habits.index") ? 'font-bold underline' : ''}} text-md border-r-2 pr-2 border-red-600 hover:underline">
                        Hoje
                    </a>
                </li>
                <li>
                    <a href="#" class=" {{ Route::is("habits.index") ? 'font-bold ' : ''}} text-md border-r-2 pr-2 border-red-600 hover:underline">
                        Histórico
                    </a>
                </li>
                <li>
                    <a href="#" class=" {{ Route::is("habits.index") ? 'font-bold' : ''}} text-md border-r-2 pr-2 border-red-600 hover:underline">
                        Calendário
                    </a>
                </li>
                <li>
                    <a href="#" class=" {{ Route::is("habits.index") ? 'font-bold' : ''}} text-md border-r-2 pr-2 border-red-600 hover:underline">
                        Gerenciar hábitos
                    </a>
                </li>
            </ul>
        </nav>
</div>