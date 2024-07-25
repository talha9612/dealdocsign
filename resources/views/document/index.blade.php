@extends('layouts.app')
@push('title')
    Document
@endpush
@section('content')
    <div class="container template-page">
        <div class="top-head">
            <div class="heading">
                <h2>Documents</h2>
            </div>
            <div class="search-doc" id="search-doc">
                <input type="search" id="" placeholder="Search document">
            </div>

        </div>
        <div class="tab">
            <button class="tablinks active" onclick="openTab(event, 'All')" id="defaultOpen">All</button>
            <button class="tablinks" onclick="openTab(event, 'INeedToSign')" id="slefsigned">I Need to Sign</button>
            <button class="tablinks" onclick="openTab(event, 'WaitingForOthers')" id="waiting">Waiting for Others</button>
            <button class="tablinks" onclick="openTab(event, 'ExpiringSoon')" id="expriring">Expiring Soon</button>
            <button class="tablinks" onclick="openTab(event, 'Completed')" id="compelted">Completed</button>
            <button class="tablinks" onclick="openTab(event, 'Draft')">Draft</button>
        </div>

        <div id="search-results"></div>
        <div id="All" class="tabcontent">
            <table id="" class="table table-bordered table-hover">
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
                                    $initials = array_map(function ($name) {
                                        return substr($name, 0, 1);
                                    }, $resepNames);
                                    $initialsString = implode(',', $initials);
                                } else {
                                    $initialsString = 'Self Signature';
                                }
                            @endphp

                            <td><span class="">{{ $initialsString }}</span></td>
                            <td>
                                @if ($document->status == 'completed')
                                    <span class="badge badge-success">{{ $document->status }}</span>
                                @else
                                    <span class="badge badge-warning">{{ $document->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <span class="dropbtn">More</span>
                                    <div class="dropdown-content">
                                        <a href="{{ route('document.view', $document->primary_id) }}"
                                            class="view-document">View
                                            Document</a>
                                    <a href="javascript:;" class="duplicate" data-id="{{ $document->id }}">Duplicate</a>
                                        <a class="move-to">Move to</a>
                                        <a href="{{ route('document.download', $document->id) }}"
                                            class="download">Download</a>
                                        <a href="{{ route('document.soft-delete', $document->primary_id) }}" class="delete"
                                            data-id="{{ $document->primary_id }}">Delete</a>
                                        <div class="move-to-dropdown">
                                            @foreach ($folders as $folder)
                                                <a href="#" class="move-to-folder"
                                                    data-folder-id="{{ $folder->id }}"
                                                    data-document-id="{{ $document->id }}">{{ $folder->name }}</a>
                                            @endforeach
                                        </div>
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

        <div id="INeedToSign" class="tabcontent">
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
                    
                </tbody>
            </table>
        </div>

        <div id="WaitingForOthers" class="tabcontent">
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
                    @forelse ($pendings as $index=>$pending)
                        <tr>
                            <td>{{ ++$index }}</td>
                            <td>{{ $pending->document_name }}</td>
                            @php
                                $resepNames = json_decode($pending->resep_name, true);
                                if (is_array($resepNames)) {
                                    $initials = array_map(function ($name) {
                                        return substr($name, 0, 1);
                                    }, $resepNames);
                                    $initialsString = implode(',', $initials);
                                } else {
                                    $initialsString = 'Self Signature';
                                }
                            @endphp

                            <td>{{ $initialsString }}</td>
                            <td>
                                @if ($pending->status == 'completed')
                                    <span class="badge badge-success">{{ $pending->status }}</span>
                                @else
                                    <span class="badge badge-warning">{{ $pending->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="dropbtn">More</button>
                                    <div class="dropdown-content">
                                        <a href="{{ route('document.view', $pending->primary_id) }}"
                                            class="view-document">View
                                            Document</a>
                                        <a href="javascript:;" class="duplicate" data-id="{{ $pending->id }}">Duplicate</a>
                                        <a class="move-to">Move to</a>
                                        <a href="{{ route('document.download', $pending->id) }}"
                                            class="download">Download</a>
                                        <a href="{{ route('document.soft-delete', $pending->id) }}" class="delete"
                                            data-id="{{ $pending->id }}">Delete</a>
                                        <div class="move-to-dropdown">
                                            @foreach ($folders as $folder)
                                                <a href="#" class="move-to-folder"
                                                    data-folder-id="{{ $folder->id }}"
                                                    data-document-id="{{ $pending->id }}">{{ $folder->name }}</a>
                                            @endforeach
                                        </div>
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

        <div id="ExpiringSoon" class="tabcontent">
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
                    @forelse ($expired as $index=>$expire)
                        <tr>
                            <td>{{ ++$index }}</td>
                            <td>{{ $expire->document_name }}</td>
                            @php
                                $resepNames = json_decode($expire->resep_name, true);
                                if (is_array($resepNames)) {
                                    $initials = array_map(function ($name) {
                                        return substr($name, 0, 1);
                                    }, $resepNames);
                                    $initialsString = implode(',', $initials);
                                } else {
                                    $initialsString = 'Self Signature';
                                }
                            @endphp

                            <td>{{ $initialsString }}</td>
                            <td>
                                @if ($expire->status == 'completed')
                                    <span class="badge badge-success">{{ $expire->status }}</span>
                                @else
                                    <span class="badge badge-warning">{{ $expire->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="dropbtn">More</button>
                                    <div class="dropdown-content">
                                        <a href="{{ route('document.view', $expire->primary_id) }}"
                                            class="view-document">View
                                            Document</a>
                                    <a href="javascript:;" class="duplicate" data-id="{{ $expire->id }}">Duplicate</a>
                                        <a class="move-to">Move to</a>
                                        <a href="{{ route('document.download', $expire->id) }}"
                                            class="download">Download</a>
                                        <a href="{{ route('document.soft-delete', $expire->id) }}" class="delete"
                                            data-id="{{ $expire->id }}">Delete</a>
                                        <div class="move-to-dropdown">
                                            @foreach ($folders as $folder)
                                                <a href="#" class="move-to-folder"
                                                    data-folder-id="{{ $folder->id }}"
                                                    data-document-id="{{ $expire->id }}">{{ $folder->name }}</a>
                                            @endforeach
                                        </div>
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

        <div id="Completed" class="tabcontent">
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
                    @forelse ($completed as $index=>$complete)
                        <tr>
                            <td>{{ ++$index }}</td>
                            <td>{{ $complete->document_name }}</td>
                            @php
                                $resepNames = json_decode($complete->resep_name, true);
                                if (is_array($resepNames)) {
                                    $initials = array_map(function ($name) {
                                        return substr($name, 0, 1);
                                    }, $resepNames);
                                    $initialsString = implode(',', $initials);
                                } else {
                                    $initialsString = 'Self Signature';
                                }
                            @endphp

                            <td>{{ $initialsString }}</td>
                            <td>
                                @if ($complete->status == 'completed')
                                    <span class="badge badge-success">{{ $complete->status }}</span>
                                @else
                                    <span class="badge badge-warning">{{ $complete->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="dropbtn">More</button>
                                    <div class="dropdown-content">
                                        <a href="{{ route('document.view', $complete->primary_id) }}"
                                            class="view-document">View
                                            Document</a>
                                    <a href="javascript:;" class="duplicate" data-id="{{ $complete->id }}">Duplicate</a>
                                        <a class="move-to">Move to</a>
                                        <a href="{{ route('document.download', $complete->id) }}"
                                            class="download">Download</a>
                                        <a href="{{ route('document.soft-delete', $complete->id) }}" class="delete"
                                            data-id="{{ $complete->id }}">Delete</a>
                                        <div class="move-to-dropdown">
                                            @foreach ($folders as $folder)
                                                <a href="#" class="move-to-folder"
                                                    data-folder-id="{{ $folder->id }}"
                                                    data-document-id="{{ $complete->id }}">{{ $folder->name }}</a>
                                            @endforeach
                                        </div>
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

        <div id="Draft" class="tabcontent">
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
               
            </table>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('.move-to').hover(function() {
            $(this).closest('.move-to').find('.move-to-dropdown').show();
        }, function() {
            // $(this).closest('.dropdown').find('.move-to-dropdown').hide();
        });

        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // By default open the "All" tab
        document.getElementById("defaultOpen").click();

        $(document).ready(function() {
            $('.move-to-folder').on('click', function(e) {
                e.preventDefault();
                var folderId = $(this).data('folder-id');
                var documentId = $(this).data('document-id');
                var folderName = $(this).text();

                $.ajax({
                    type: 'POST',
                    url: '{{ route('document.save-folder') }}',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'folder_id': folderId,
                        'document_id': documentId
                    },
                    beforeSend: function(response) {
                        $('.loader').show();
                    },
                    success: function(response) {
                        $('.loader').hide();
                        if (response.status === 'exists') {
                            swal("Error", "Document already exists in the folder", 'error', {
                                button: true,
                                button: "OK",
                                timer: 3000,
                            });
                        } else {
                            console.log(response);
                            swal("Success", "Document moved to folder '" + folderName + "'", 'success', {
                                button: true,
                                button: "OK",
                                timer: 3000,
                            });
                        }
                    }
                });

            });
        });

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
    <script>
$(document).ready(function() {
    $('#search-doc input').on('keyup', function() {
        $('.loader').show();
        var query = $(this).val();
        if (query == '') {
            $('.loader').hide();
            $('#search-results').html('');
            $('#All').show();
        } else {
            $.ajax({
                type: 'GET',
                url: '{{ route('document.search') }}',
                data: { query: query },
                success: function(data) {
                    var documents = data;
                    if (documents.length === 0) {
                        $('.loader').hide();
                        $('#search-results').html('<h3 style="margin-top: 10px; text-align: center;">Document not found</h3>');
                        $('#All').hide();
                    } else {
                        var html = '';
                        html += '<table style="margin-top: 20px;"  id="" class="table table-bordered table-hover">';
                        html += '<thead>';
                        html += '<tr>';
                        html += '<th>ID</th>';
                        html += '<th>Document</th>';
                        html += '<th>Recipients</th>';
                        html += '<th>Status</th>';
                        html += '<th>Actions</th>';
                        html += '</tr>';
                        html += '</thead>';
                        html += '<tbody>';
                        $.each(documents, function(index, doc) {
                            html += '<tr>';
                            html += '<td>' + (index + 1) + '</td>';
                            html += '<td>' + doc.document_name + '</td>';
                            var resepNames = JSON.parse(doc.resep_name);
                            if (Array.isArray(resepNames)) {
                                var initials = resepNames.map(function(name) {
                                    return name.substring(0, 1);
                                });
                                var initialsString = initials.join(',');
                            } else {
                                var initialsString = 'Self Signature';
                            }
                            html += '<td><span class="">' + initialsString + '</span></td>';
                            html += '<td>';
                            if (doc.status == 'completed') {
                                html += '<span class="badge badge-success">' + doc.status + '</span>';
                            } else {
                                html += '<span class="badge badge-warning">' + doc.status + '</span>';
                            }
                            html += '</td>';
                            html += '<td>';
                            html += '<div class="dropdown">';
                            html += '<span class="dropbtn">More</span>';
                            html += '<div class="dropdown-content">';
                            html += '<a href="' + '{{ route('document.view', '') }}/' + doc.primary_id + '" class="view-document">View Document</a>';
                            html += '<a href="javascript:;" class="duplicate" data-id="' + doc.id + '">Duplicate</a>';
                            html += '<a class="move-to">Move to</a>';
                            html += '<a href="' + '{{ route('document.download', '') }}/' + doc.id + '" class="download">Download</a>';
                            html += '<a href="' + '{{ route('document.soft-delete', '') }}/' + doc.primary_id + '" class="delete" data-id="' + doc.primary_id + '">Delete</a>';
                            html += '<div class="move-to-dropdown">';
                            @foreach ($folders as $folder)
                                html += '<a href="#" class="move-to-folder" data-folder-id="' + {{ $folder->id }} + '" data-document-id="' + doc.id + '">' + {{ $folder->name }} + '</a>';
                            @endforeach
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';
                            html += '</td>';
                            html += '</tr>';
                        });
                        html += '</tbody>';
                        html += '</table>';
                        $('#All').hide();
                        $('.loader').hide();
                        $('#search-results').html(html);
                    }
                }
            });
        }
    });
});
    </script>
@endpush
