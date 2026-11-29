
@extends('layouts.app')

@section('title', 'Data Member')

@section('content')
    <h2>Data Member</h2>

    <ul>
        @foreach ($members as $member)
    <tr>
        <td>{{ $member->member_code }}</td>
        <td>{{ $member->name }}</td>
        <td>{{ $member->phone ?? '-' }}</td>
    </tr>
@endforeach
    </ul>
@endsection
