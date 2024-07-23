@extends('layouts.app')
@push('title')
    Folder Create
@endpush
@section('content')
        <div class="container create-folder">
            <div style="float: right;">
                <a class="btn btn-primary" href="{{ route('folders.index') }}">Back</a>
            </div>
            <div style="margin-top: 50px; margin-bottom: 50px;" class="card">
                <form action="{{ route('folders.store') }}" method="POST">
                    @csrf
                    <label for="">Enter Name Of the Folder</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                        value="{{ old('name') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
@endsection