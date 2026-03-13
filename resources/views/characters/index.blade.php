@extends('layout.app')

@section('content')

<h1 class="fw-bold">Characters</h1>

<div class="mb-4">
    <a href="{{ route('characters.create') }}" class="btn btn-outline-dark">
        + Create character
    </a>
</div>

<div class="row row-cols-1 g-4">
    @forelse($characters as $character)
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="fw-bold mb-1">{{ $character->name }}</h5>
                        <p class="mb-0 text-muted">{{ $character->power }}</p>
                        <small class="text-muted">{{ $character->universe }}</small>
                    </div>

                    <div class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Actions
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('characters.edit', $character->id) }}">
                                        Edit
                                    </a>
                                </li>

                                <li>
                                    <form action="{{ route('characters.destroy', $character->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item" onclick="return confirm('Delete this Character?')">
                                            Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    @empty
        <p>No characters added yet.</p>
    @endforelse
</div>

@endsection