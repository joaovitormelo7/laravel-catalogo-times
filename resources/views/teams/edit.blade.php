@extends('layouts.app')

@section('content')
    <h2>Editar time: {{ $team->name }}</h2>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('teams.update', $team) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nome do time</label>
        <input type="text" name="name" value="{{ old('name', $team->name) }}" required>

        <label>Cidade</label>
        <input type="text" name="city" value="{{ old('city', $team->city) }}">

        <label>Estado (UF)</label>
        <input type="text" name="state" value="{{ old('state', $team->state) }}" maxlength="2">

        <label>Estádio</label>
        <input type="text" name="stadium" value="{{ old('stadium', $team->stadium) }}">

        <label>Série</label>
        <select name="division">
            <option value="">Selecione...</option>
            @foreach(['A','B','C','D'] as $div)
                <option value="{{ $div }}" @selected(old('division', $team->division) == $div)>{{ $div }}</option>
            @endforeach
        </select>

        <label>Escudo (PNG/JPG)</label>
        @if($team->logo_path)
            <div>
                <img src="{{ asset('storage/' . $team->logo_path) }}" alt="{{ $team->name }}" width="80">
            </div>
        @endif
        <input type="file" name="logo" accept="image/png,image/jpg,image/jpeg">

        <button type="submit">Atualizar</button>
    </form>
@endsection
