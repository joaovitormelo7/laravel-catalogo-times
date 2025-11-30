@extends('layouts.app')

@section('content')
    <h2>Cadastrar novo time</h2>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nome do time</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Cidade</label>
        <input type="text" name="city" value="{{ old('city') }}">

        <label>Estado (UF)</label>
        <input type="text" name="state" value="{{ old('state') }}" maxlength="2">

        <label>Estádio</label>
        <input type="text" name="stadium" value="{{ old('stadium') }}">

        <label>Série</label>
        <select name="division">
            <option value="">Selecione...</option>
            @foreach(['A','B','C','D'] as $div)
                <option value="{{ $div }}" @selected(old('division') == $div)>{{ $div }}</option>
            @endforeach
        </select>

        <label>Escudo (PNG/JPG)</label>
        <input type="file" name="logo" accept="image/png,image/jpg,image/jpeg">

        <button type="submit">Salvar</button>
    </form>
@endsection
