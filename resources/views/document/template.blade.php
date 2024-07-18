@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DealDocSign Documents</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/document.css') }}">
    <style>
                        .loader{
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: url('{{ asset('assets/img/spinner2.gif') }}') 50% 50% no-repeat rgb(63 62 51 / 27%);
            background-size: 120px
        }
        /* Table styles */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        /* Table bordered styles */
        .table-bordered {
            border: 1px solid #ddd;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table-bordered th {
            background-color: #f0f0f0;
        }

        /* Table hover styles */
        .table-hover tbody tr:hover {
            background-color: #f5f5f5;
        }

        /* Thead styles */
        .thead {
            background-color: #f0f0f0;
            border-bottom: 1px solid #ddd;
        }

        .thead th {
            font-weight: bold;
            vertical-align: bottom;
            border-bottom: 2px solid #ddd;
        }

        /* Th styles */
        .th {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        /* Tbody styles */
        .tbody {
            border-top: 1px solid #ddd;
        }

        /* Tr styles */
        .tr {
            border-bottom: 1px solid #ddd;
        }

        /* Td styles */
        .td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .container {
            max-width: 1200px;
            /* adjust the max width to your liking */
            margin: 40px auto;
            /* add some margin to create space around the container */
            padding: 20px;
            /* add some padding to create space inside the container */
            background-color: #fff;
            /* set a background color, optional */
            border: 1px solid #ddd;
            /* add a border, optional */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            /* add a subtle shadow, optional */
        }

        .badge-success {
            background-color: #28a745;
            color: #ffffff;
            padding: 0.25em 0.5em;
            font-size: 75%;
            font-weight: bold;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .badge-warning {
            background-color: #ff9900;
            color: #ffffff;
            padding: 0.25em 0.5em;
            font-size: 75%;
            font-weight: bold;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        /* Dropdown styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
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
    </style>
</head>

<body>
    <div class="loader" style="display: none;"></div>
    <div class="container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Document</th>
                    <th>Recipients</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $index=>$document)
                <tr>
                    <td>{{ ++$index }}</td>
                    <td>{{ $document->document_name }}</td>
                    @php
                    $resepNames = json_decode($document->resep_name, true);
                    if (is_array($resepNames)) {
                        $initials = array_map(function($name) { return substr($name, 0, 1); }, $resepNames);
                        $initialsString = implode(',', $initials);
                    } else {
                        $initialsString = 'Self Signature';
                    }
                @endphp

                <td>{{ $initialsString }}</td>
                    <td>
                        @if($document->status == 'completed')
                            <span class="badge badge-success">{{ $document->status }}</span>
                        @else
                            <span class="badge badge-warning">{{ $document->status }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="dropbtn">More</button>
                            <div class="dropdown-content">
                                <a href="{{ route('document.view',$document->id) }}" class="view-document">View</a>
                                <a href="{{ route('document.edit',$document->id) }}" class="edit-document">Edit</a>
                                <a href="{{ route('document.download',$document->id) }}" class="download">Download</a>
                                <a href="javascript:;" class="duplicate" data-id="{{ $document->id }}">Duplicate</a>
                                <a href="{{ route('document.soft-delete',$document->id) }}" class="delete" data-id="{{ $document->id }}">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td style="text-align: center;" colspan="5">No documents found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.0.0/dist/html2canvas.min.js"></script>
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
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            var duplicateUrl = '{{ route('document.duplicate') }}';
            $('.duplicate').on('click', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: duplicateUrl,
                    data: { id: id },
                    beforeSend: function(response){
                        $('.loader').show();
                    },
                    success: function(data) {
                        swal("Success","Duplicate Created Successfully",'success' ,{
                            button:true,
                            button:"OK",
                            timer:3000,
                        });
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        $('.loader').hide();
                        swal("Error",'Error duplicating document: ' + error,'error' ,{
                            button:true,
                            button:"OK",
                            timer:3000,
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>
@endsection