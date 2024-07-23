@extends('layouts.app')
@push('title')
    Folder Edit
@endpush
@section('content')
    <div class="container create-folder">
        <div style="float: right;">
            <a class="btn btn-primary" href="{{ route('folders.index') }}">Folder</a>
        </div>
        <div style="margin-top: 50px; margin-bottom: 50px;" class="card">
            <form action="{{ route('folders.update',$folder->id) }}" method="POST">
                @csrf
                @method('PUT')
                <label for="">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $folder->name }}"> 
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

@endsection