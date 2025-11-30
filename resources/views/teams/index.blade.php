@extends('layouts.app')

@section('content')
    <h2>Times cadastrados</h2>

    <a href="{{ route('teams.create') }}">+ Novo time</a>

    <table>
        <thead>
            <tr>
                <th>Escudo</th>
                <th>Nome</th>
                <th>Cidade/UF</th>
                <th>Estádio</th>
                <th>Série</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        @forelse($teams as $team)
            <tr>
                <td>
                    @if($team->logo_path)
                        <img src="{{ asset('storage/' . $team->logo_path) }}" alt="{{ $team->name }}" width="60">
                    @endif
                </td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->city }} - {{ $team->state }}</td>
                <td>{{ $team->stadium }}</td>
                <td>{{ $team->division }}</td>
                <td>
                    <a href="{{ route('teams.edit', $team) }}">Editar</a>
                    <form action="{{ route('teams.destroy', $team) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este time?')">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Nenhum time cadastrado ainda.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $teams->links() }}
@endsection
