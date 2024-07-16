<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card {
            cursor: pointer;
            width: 300px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        .card.card-header {
            background-color: #f7f7f7;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .card.card-body {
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

        /* Dropdown styles */
        .dropdown {
            position: relative;
            display: inline-block;
            float: right;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown:hover .fa-ellipsis-v {
            color: #337ab7;
        }
        .card:hover {
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
}
    </style>
</head>

<body>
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
                                <a href="#" onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('delete-folder-{{ $folder->id }}').submit();">Delete</a>
                            </div>
                        </div>
                        <p><b>{{ $folder->name }}</b></p>
                        <form id="delete-folder-{{ $folder->id }}" action="{{ route('folders.destroy', $folder->id) }}" method="post" style="display: none;">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @if (Session::has('success'))
    <script>
        swal("Success","{{ Session::get('success') }}",'success' ,{
         button:true,
         button:"OK",
         timer:3000,
        });
    </script>
    @endif
    @if (Session::has('error'))
    <script>
        swal("Error","{{ Session::get('error') }}",'error' ,{
         button:true,
         button:"OK",
         timer:3000,
        });
    </script>
    @endif
</body>

</html>