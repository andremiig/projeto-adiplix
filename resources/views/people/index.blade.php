<h1>Pessoas</h1>

<a href="/people/create">Criar</a>

@foreach($people as $person)
    <p>
        {{ $person->name }} - {{ $person->email }}

        <a href="/people/{{ $person->id }}/edit">Editar</a>

        <form method="POST" action="/people/{{ $person->id }}">
            @csrf
            @method('DELETE')
            <button>Excluir</button>
        </form>
    </p>
@endforeach