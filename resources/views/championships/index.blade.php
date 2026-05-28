@extends('layouts.app')
@section('title', 'Indice de campeonatos')
@section('content')
    <h1>Indice de campeonatos</h1>

    <x-errors />


        <form action="{{ url('/') }}" method="GET">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" value="{{ $nombre }}">
<br>
            <label for="sport">Deporte:</label>
            <select name="sport" id="sport">
                <option value="">Todos los directores</option>

               @foreach ($availableSports as $sport)
                    <option value="{{$sport}}" >
                        {{$sport }}
                    </option>
                @endforeach
            </select>
<br>
            <label for="ciudad">Ciudad:</label>
            <input type="text" name="ciudad" id="ciudad" value="{{ $ciudad }}">
<br>
            <button type="submit">Buscar</button>
        </form>

        <hr>
    @if ($championships->isEmpty()&& $nombre != '')
        <p>No hay campeonatos encontrados</p>
    @else
      

        @foreach ($championships as $championship)

            <article>
                    <h2>{{ $championship->name}}</h2>
                

                <p>Deporte: {{ $championship->sport }}</p>

                <p>Ciudad: {{ $championship->city }}</p>
                <p>Inicio: {{ $championship->start_date }}</p>
                <p>Fin: {{ $championship->end_date }}</p>
                
                <p>Equipos: <a href="{{ url('/championships/'.$championship->id) }}">{{ $championship->teams->count() }}</p></a>

                
                <br>
                <form action="{{ url('/championships/' . $championship->id . '/delete') }}" method="post">
                    @csrf
                    <button type="submit" onclick="return confirm('¿Seguro que quieres borrar {{$championship->name}}?')">
                        Eliminar
                    </button>
                </form><br>
                
            </article>
        @endforeach

    @endif

    <br>

    <a href="{{ url('/movies') }}">Volver al listado</a>
@endsection