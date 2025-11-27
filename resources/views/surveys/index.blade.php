@extends('layouts.app')

@section('title', 'Encuesta')

@section('content')

<h2>Encuesta</h2>

<a href="{{ route('surveys.create') }}">Crear nueva encuesta</a>

<hr>

@if($surveys->isEmpty())
    <p>No hay encuestas activas.</p>
@else
    <ul>
        @foreach($surveys as $survey)
            <li>
                <strong>{{ $survey->question }}</strong>
                <br>
                <small>Creada: {{ $survey->created_at->diffForHumans() }}</small>
                <br><br>

                <a href="{{ route('surveys.show', $survey) }}">Votar</a> |
                <a href="{{ route('surveys.results', $survey) }}">Ver resultados</a>

                <br><br>
            </li>
        @endforeach
    </ul>
@endif

@endsection
