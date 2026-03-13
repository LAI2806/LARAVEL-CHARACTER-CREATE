@extends('layout.app')

@section('content')

<h1>Create Character</h1>
<form action="{{ route('characters.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" placeholder="Name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Power</label>
        <input type="text" name="power" placeholder="Power" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Universe</label>
        <input type="text" name="universe" placeholder="Universe" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-outline-dark">Add Character</button>
    <a href="{{ route('characters.index') }}" class="btn btn-outline-danger">Cancel</a>
</form>
@endsection