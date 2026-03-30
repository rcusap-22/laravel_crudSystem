@extends('layouts.app')

@section('content')

<h2 class="mb-3">Members List</h2>

<table class="table table-bordered table-striped shadow">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Address</th>
            <th>Contact</th>
            <th>Gender</th>
            <th>Ministry</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($members as $member)
        <tr>
            <td>{{ $member->full_name }}</td>
            <td>{{ $member->address }}</td>
            <td>{{ $member->contact }}</td>
            <td>{{ $member->gender }}</td>
            <td>{{ $member->ministry }}</td>
            <td>
                <a href="/members/{{ $member->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/members/{{ $member->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection