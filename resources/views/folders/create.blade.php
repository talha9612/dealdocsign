@extends('layouts.app')
@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        <style>
            /* Add some basic styling to our container */
            .container {
                max-width: 800px;
                margin: 40px auto;
                padding: 20px;
                background-color: #f9f9f9;
                border: 1px solid #ddd;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            /* Add some basic styling to our card */
            .card {
                width: 90%;
                background-color: #fff;
                border: 1px solid #ddd;
                height: 120px;
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin: 20px;
            }

            .card .card-header {
                padding: 10px;
            }

            .card .card-body {
                padding: 20px;
            }

            /* Button styles */
            .btn {
                /* Reset button styles */
                border: none;
                padding: 10px 20px;
                text-decoration: none;
                font-size: 16px;
                cursor: pointer;
                border-radius: 5px;
            }

            /* Primary button styles */
            .btn-primary {
                background-color: #337ab7;
                /* Blue color */
                color: #ffffff;
                /* White text color */
            }

            .btn-primary:hover {
                background-color: #23527c;
                /* Darker blue color on hover */
            }

            .form-control {
                /* General styles */
                display: block;
                width: 80%;
                padding: 0.5rem 0.75rem;
                font-size: 1rem;
                font-family: inherit;
                line-height: 1.5;
                color: #495057;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid #ced4da;
                border-radius: 0.25rem;
                transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;

                /* Focus state */
                &:focus {
                    border-color: #80bdff;
                    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                }

                /* Disabled state */
                &:disabled {
                    background-color: #e9ecef;
                    opacity: 0.65;
                }

                /* Error state */
                &.is-invalid {
                    border-color: #dc3545;
                    padding-right: calc(1.5em + 0.75rem);
                    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4'/%3e%3c/svg%3e");
                    background-repeat: no-repeat;
                    background-position: right calc(0.375em + 0.1875rem) center;
                    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
                }
            }

            .text-danger {
                color: #dc3545;
                /* red color */
                font-weight: bold;
            }

            .text-danger:hover {
                color: #c82333;
                /* darker red color on hover */
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div style="float: right;">
                <a class="btn btn-primary" href="{{ route('folders.index') }}">Folder</a>
            </div>
            <div style="margin-top: 50px; margin-bottom: 50px;" class="card">
                <form action="{{ route('folders.store') }}" method="POST">
                    @csrf
                    <label for="">Name</label>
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
