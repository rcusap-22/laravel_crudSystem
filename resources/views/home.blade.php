@extends('layouts.app')

@section('content')

<div class="text-center">
    <h1 class="mb-3">Church Management System</h1>
    <p class="text-muted">Manage your church members efficiently</p>
</div>

<div class="row mt-4">

    <div class="col-md-6">
        <div class="card shadow p-4 text-center">
            <h4>Add Member</h4>
            <p>Create a new member record</p>
            <a href="/members/create" class="btn btn-success">Add Member</a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-4 text-center">
            <h4>View Members</h4>
            <p>Check all registered members</p>
            <a href="/members" class="btn btn-primary">View Members</a>
        </div>
    </div>

</div>

@endsection