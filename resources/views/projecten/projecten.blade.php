@extends('layouts.app')

 

@section('title', 'Mijn projecten')
@section('content')
    <h1>Mijn projecten</h1>
    @forelse ($projecten as $project)
        <article>
            <h2>{{ $project['naam'] }}</h2>
            <p>{{ $project['beschrijving'] }}</p>
            <p>Programmeertaal: {{ $project['taal'] }}</p>
            @if ($project['afgerond'])
                <p>Status: afgerond</p>
            @else
                <p>Status: nog niet afgerond</p>
            @endif
        </article>
    @empty
        <p>Er zijn nog geen projecten</p>
    @endforelse
@endsection