@extends('layout.layout')

@section('content')
    <table>
        <tr>
            <th> Id </th>
            <th> Nome </th>
            <th> Cpf </th>
            <th> curso </th>
        </tr>

        @foreach($alunos as $aluno)
            <tr>
                <td> {{ $aluno->id }} </td>
                <td> {{ $aluno->nome }} </td>
                <td> {{ $aluno->cpf }} </td>
                <td> {{ $aluno->curso }} </td>
            </tr>
        @endforeach
    </table>

@endsection