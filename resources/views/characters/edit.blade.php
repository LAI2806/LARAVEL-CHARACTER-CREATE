@extends('layout.app')

@section('content')

<h1>Edit Character</h1>
<form action="{{ route('characters.update', $character->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ $character->name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Power</label>
        <input type="text" name="power" class="form-control" value="{{ $character->power }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Universe</label>
        <input type="text" name="universe" class="form-control" value="{{ $character->universe }}" required>
    </div>
    <button type="submit" class="btn btn-outline-dark">Save Character</button>
    <a href="{{ route('characters.index') }}" class="btn btn-outline-danger">Cancel</a>
</form>
@endsection