@extends ('layouts.app')

@section('title', 'Detalles de campeonato')

@section('content')
    <h1>Detalles del campeonato {{ $championship->name }}</h1>
    <p>{{ $championship->sport }}</p>
    <p>Se juega del {{ $championship->start_date }} al {{ $championship->end_date }}, en {{ $championship->city }}</p>
    <p>Equipos inscritos: {{ $championship->teams->count() }}</p>


<hr>
    @if ($championship->teams->isEmpty())
        <p>Este campeonato no tiene equipos.</p>
        <hr>

    @else

        <ul>
            @foreach ($championship->teams as $team)
                <li>
                    <strong>Equipo: {{ $team->name }}</strong> - Ciudad: {{ $team->country }}
                   
                </li>

                <hr>
            @endforeach
        </ul>

    @endif

    <a href="{{ url('/') }}">Volver al listado</a>

@endsection