@extends('layouts.app')
@push('title')
    Folder
@endpush
@section('content')
    <div class="folder-page">
        <div class="container">
            <div style="float: right;">
                <a class="btn btn-primary" href="{{ route('folders.create') }}">Create Folder</a>
            </div>
            <div style="margin-top: 40px;" class="row">
                @forelse ($folders as $folder)
                    <div class="col-md-6 col-12 cards">
                        
                        <div class="card" onclick="location.href='{{ route('folders.show', $folder->primary_id) }}'">
                            <i class="fa fa-folder folder-icon" aria-hidden="true"></i>
                            <div class="card-body">
                                <div class="dropdown"> <!-- Move the dropdown to the top -->
                                    <i class="fas fa-ellipsis-v" data-toggle="dropdown"></i>
                                    <div class="dropdown-content">
                                        <a href="{{ route('folders.show', $folder->primary_id) }}">View</a>
                                        <a href="{{ route('folders.edit', $folder->primary_id) }}">Edit</a>
                                        <a href="#"
                                            onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('delete-folder-{{ $folder->primary_id }}').submit();">Delete</a>
                                    </div>
                                </div>
                                <p><b>{{ $folder->name }}</b></p>
                                <form id="delete-folder-{{ $folder->primary_id }}"
                                    action="{{ route('folders.destroy', $folder->primary_id) }}" method="post"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    No Folders Found
                @endforelse
            </div>
        </div>
    </div>
@endsection