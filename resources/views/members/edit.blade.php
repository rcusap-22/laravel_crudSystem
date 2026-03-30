@extends('layouts.app')

@section('content')

<h2 class="mb-3">Edit Member</h2>

<form method="POST" action="/members/{{ $member->id }}" class="card p-4 shadow">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" value="{{ $member->full_name }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="{{ $member->address }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Contact</label>
    <input type="text" name="contact" class="form-control" value="{{ $member->contact }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-control">
        <option {{ $member->gender == 'Male' ? 'selected' : '' }}>Male</option>
        <option {{ $member->gender == 'Female' ? 'selected' : '' }}>Female</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Ministry</label>
    <select name="ministry" class="form-control">
        <option {{ $member->ministry == 'Choir' ? 'selected' : '' }}>Choir</option>
        <option {{ $member->ministry == 'Usher' ? 'selected' : '' }}>Usher</option>
        <option {{ $member->ministry == 'Youth' ? 'selected' : '' }}>Youth</option>
    </select>
</div>

<button type="submit" class="btn btn-primary">Update Member</button>

</form>

@endsection