@extends('layouts.app')
@section('title', 'Mijn profiel')
@section('content')
    <h1>{{ $naam }}</h1>
    <p>Opleiding: {{ $opleiding }}</p>
    <p>Leerjaar: {{ $leerjaar }}</p>
    @if ($beschikbaar)
        <p>Beschikbaar voor een project</p>
    @else
        <p>Niet beschikbaar voor een project</p>
    @endif
@endsection