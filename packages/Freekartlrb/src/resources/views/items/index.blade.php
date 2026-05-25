@extends('layouts.app')

@section('content')
    <h2 class="h4 mb-3">Welcome, {{ auth()->user()->username }}</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="h5 mb-3">Your Items</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th style="width: 160px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="{{ route('items.edit', $item->id) }}">Edit</a>
                                <form class="d-inline" method="post" action="{{ route('items.destroy', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Delete this item?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No items found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

