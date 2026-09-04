<h1>Hello world!</h1>
<p>
    Olá, {{ $name }}
</p>
<p>
    Seus hábitos são:
</p>
<ul>
        @foreach ($habits as $item)
    <li>
        {{ $item }}
    </li>
    @endforeach
    </li>
</ul>
