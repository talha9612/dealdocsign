@extends('layouts.app')
@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    </head>

    <body class="folder-page">
        <div class="container">
            <div style="float: right;">
                <a class="btn btn-primary" href="{{ route('folders.create') }}">Create Folder</a>
            </div>
            <div style="margin-top: 40px;" class="row">
                @forelse ($folders as $folder)
                    <div class="col-md-6 col-12">
                        <div class="card" onclick="location.href='{{ route('folders.show', $folder->id) }}'">
                            <div class="card-body">
                                <div class="dropdown"> <!-- Move the dropdown to the top -->
                                    <i class="fas fa-ellipsis-v" data-toggle="dropdown"></i>
                                    <div class="dropdown-content">
                                        <a href="{{ route('folders.show', $folder->id) }}">View</a>
                                        <a href="{{ route('folders.edit', $folder->id) }}">Edit</a>
                                        <a href="#"
                                            onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('delete-folder-{{ $folder->id }}').submit();">Delete</a>
                                    </div>
                                </div>
                                <p><b>{{ $folder->name }}</b></p>
                                <form id="delete-folder-{{ $folder->id }}"
                                    action="{{ route('folders.destroy', $folder->id) }}" method="post"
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
            integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        @if (Session::has('success'))
            <script>
                swal("Success", "{{ Session::get('success') }}", 'success', {
                    button: true,
                    button: "OK",
                    timer: 3000,
                });
            </script>
        @endif
        @if (Session::has('error'))
            <script>
                swal("Error", "{{ Session::get('error') }}", 'error', {
                    button: true,
                    button: "OK",
                    timer: 3000,
                });
            </script>
        @endif
    </body>

    </html>
@endsection