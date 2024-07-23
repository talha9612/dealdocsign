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
                <div class="search-doc">
                    <input type="search" placeholder="Search document">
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

            <div id="All" class="tabcontent">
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
                                            <a href="{{ route('document.view', $document->id) }}" class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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

                                <td>{{ $initialsString }}</td>
                                <td>
                                    @if ($document->status == 'completed')
                                        <span class="badge badge-success">{{ $document->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $document->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="dropbtn">More</button>
                                        <div class="dropdown-content">
                                            <a href="{{ route('document.view', $document->id) }}"
                                                class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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

                                <td>{{ $initialsString }}</td>
                                <td>
                                    @if ($document->status == 'completed')
                                        <span class="badge badge-success">{{ $document->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $document->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="dropbtn">More</button>
                                        <div class="dropdown-content">
                                            <a href="{{ route('document.view', $document->id) }}"
                                                class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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

                                <td>{{ $initialsString }}</td>
                                <td>
                                    @if ($document->status == 'completed')
                                        <span class="badge badge-success">{{ $document->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $document->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="dropbtn">More</button>
                                        <div class="dropdown-content">
                                            <a href="{{ route('document.view', $document->id) }}"
                                                class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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

                                <td>{{ $initialsString }}</td>
                                <td>
                                    @if ($document->status == 'completed')
                                        <span class="badge badge-success">{{ $document->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $document->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="dropbtn">More</button>
                                        <div class="dropdown-content">
                                            <a href="{{ route('document.view', $document->id) }}"
                                                class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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

                                <td>{{ $initialsString }}</td>
                                <td>
                                    @if ($document->status == 'completed')
                                        <span class="badge badge-success">{{ $document->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $document->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="dropbtn">More</button>
                                        <div class="dropdown-content">
                                            <a href="{{ route('document.view', $document->id) }}"
                                                class="view-document">View
                                                Document</a>
                                            <a class="move-to">Move to</a>
                                            <a href="{{ route('document.download', $document->id) }}"
                                                class="download">Download</a>
                                            <a href="{{ route('document.soft-delete', $document->id) }}" class="delete"
                                                data-id="{{ $document->id }}">Delete</a>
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
                url: '{{ route('document.update-folder') }}',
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
                    console.log(response);
                    swal("Success", "Document moved to folder '" + folderName + "'",
                        'success', {
                            button: true,
                            button: "OK",
                            timer: 3000,
                        });
                }
            });
        });
    });
</script>
@endpush