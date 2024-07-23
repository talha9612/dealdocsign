@extends('layouts.app')
@push('title')
    Account Setting
@endpush
@section('content')
    <div class="account-page">
        <div class="account-container">
            <h3>Update Information</h3>
            <div class="card">
                <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label for="">Username</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                name="username" value="{{ auth()->user()->username }}">
                            @error('username')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ auth()->user()->email }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-12" style="margin-top: 20px;">
                            <label for="">Profile Pic</label>
                            <input type="file" class="form-control @error('profile_pic') is-invalid @enderror"
                                name="profile_pic">
                            <br>
                            @if (!empty(auth()->user()->profile_pic))
                                <img height="100px" src="{{ asset('storage/profile_pics/' . auth()->user()->profile_pic) }}"
                                    alt="">
                            @endif
                            @error('profile_pic')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="account-container">
            <h3>Update Password</h3>
            <div class="card2">


                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label for="old_password">Old Password</label>
                            <input type="password" class="form-control @error('old_password') is-invalid @enderror"
                                name="old_password" required>
                            @error('old_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6" style="margin-top: 10px;">
                            <label for="password_confirmation">Confirm New Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
