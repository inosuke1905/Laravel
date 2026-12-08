@extends('layouts.app')

@section('title', 'Project toevoegen')

@section('content')
    <h1>Project toevoegen</h1>

    <form method="POST" action="/projecten">
        @csrf

        <div>
            <label for="naam">Naam</label>

            <input
                type="text"
                id="naam"
                name="naam"
                value="{{ old('naam') }}"
            >
            @error('naam')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="beschrijving">Beschrijving</label>

            <textarea
                id="beschrijving"
                name="beschrijving"
            >{{ old('beschrijving') }}</textarea>
            @error('beschrijving')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="moeilijkheid">Moeilijkheidsniveau</label>

            <select id="moeilijkheid" name="moeilijkheid">
                <option value="beginner" @selected(old('moeilijkheid') === 'beginner')>Beginner</option>
                <option value="gevorderd" @selected(old('moeilijkheid') === 'gevorderd')>Gevorderd</option>
                <option value="expert" @selected(old('moeilijkheid') === 'expert')>Expert</option>
            </select>
            @error('moeilijkheid')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="afgerond">Afgerond</label>

            <input
                type="checkbox"
                id="afgerond"
                name="afgerond"
                value="1"
                @checked(old('afgerond'))
            >
        </div>

        <div>
            <label for="taal">Programmeertaal</label>

            <select id="taal" name="taal">
    <option value="">Kies een programmeertaal</option>

    <option
        value="PHP"
        @selected(old('taal') === 'PHP')
    >
        PHP
    </option>

    <option
        value="JavaScript"
        @selected(old('taal') === 'JavaScript')
    >
        JavaScript
    </option>

    <option
        value="C#"
        @selected(old('taal') === 'C#')
    >
        C#
    </option>
</select>

@error('taal')
    <p style="color: red;">{{ $message }}</p>
@enderror
        </div>

        <button type="submit">Project toevoegen</button>
    </form>
@endsection