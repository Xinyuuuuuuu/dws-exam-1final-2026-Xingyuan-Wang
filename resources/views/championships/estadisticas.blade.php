@extends('layouts.app')
@section('title', 'Estadisticas de campeonatos')
@section('content')
    <h1>Estadísticas de campeonatos</h1>

    <x-errors />

        <hr>

      
@if ($championships->isEmpty())
        <p>No hay campeonatos disponibles</p>
    @else
        @foreach ($championships as $championship)

        @php
            $totalEquipos=$championship->teams->count();
        @endphp

            <article>
                    <h2>{{ $championship->name}}</h2>
                

                <p>Total equipos: {{ $totalEquipos }}</p>

                <p>Mejor equipo:</p>

            </article>
        @endforeach

    @endif

    <br>

    <a href="{{ url('/') }}">Volver al listado</a>
@endsection