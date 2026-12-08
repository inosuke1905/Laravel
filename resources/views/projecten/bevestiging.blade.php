@extends('layouts.app')

@section('title', 'Project ontvangen')

@section('content')
    <h1>Project ontvangen</h1>

    <p>Naam: {{ $project['naam'] }}</p>
    <p>Beschrijving: {{ $project['beschrijving'] }}</p>
    <p>Programmeertaal: {{ $project['taal'] }}</p>
    <p>Moeilijkheidsniveau: {{ $project['moeilijkheid'] }}</p>
    <p>Afgerond: {{ $project['afgerond'] ? 'Ja' : 'Nee' }}</p>

    <a href="/projecten/create">Nog een project toevoegen</a>
@endsection