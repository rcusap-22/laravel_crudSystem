@extends('layouts.app')

@section('content')

<h2 class="mb-3">Add Member</h2>

<form method="POST" action="/members" class="card p-4 shadow">
@csrf

<div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Contact</label>
    <input type="text" name="contact" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-control">
        <option>Male</option>
        <option>Female</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Ministry</label>
    <select name="ministry" class="form-control">
        <option>Choir</option>
        <option>Usher</option>
        <option>Youth</option>
    </select>
</div>

<button type="submit" class="btn btn-success">Add Member</button>

</form>

@endsection