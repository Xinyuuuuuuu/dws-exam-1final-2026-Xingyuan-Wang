@extends('layouts.app')
@section('title', 'Crear campeonatos')
@section('content')
    <h1>Crear campeonato</h1>

    <x-errors title="Errores al crear campeonato" />

    <form action="{{ url('/championships') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre: </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
        </div><br>
        <div>
            <label for="sport">Deporte: </label>
            <input type="text" name="sport" id="sport" value="{{ old('sport') }}">
        </div> <br>
        <div>
            <label for="city">Ciudad: </label>
            <input type="text" name="city" id="city" value="{{ old('city') }}">
        </div><br>
        <div>
            <label for="start_date">Fecha inicio: </label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}">
        </div><br>
        <div>
            <label for="end_date">Fecha fin: </label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}">
        </div>
       <br>

        <button type="submit">Guardar campeonato</button> <br>
        <a href="{{ url('/') }}">Cancelar</a>

    </form>


@endsection