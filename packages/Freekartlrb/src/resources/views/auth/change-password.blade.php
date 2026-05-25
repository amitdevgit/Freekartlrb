@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Change Password</h2>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input class="form-control" type="password" name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input class="form-control" type="password" name="new_password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input class="form-control" type="password" name="new_password_confirmation" required>
                        </div>

                        <button class="btn btn-warning" type="submit">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

