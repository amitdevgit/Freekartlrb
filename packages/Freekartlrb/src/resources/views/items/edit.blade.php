@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Edit Item</h2>

                    <form method="post" action="{{ route('items.update', $item->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input class="form-control" type="text" name="title" value="{{ old('title', $item->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4">{{ old('description', $item->description) }}</textarea>
                        </div>

                        <button class="btn btn-primary" type="submit">Update Item</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

