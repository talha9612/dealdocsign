@extends('layouts.app')
@push('title')
    Folder View
@endpush
@section('content')
    <div class="container">
        <h2 style="text-align: center;">{{ $folder->name }}</h2><br><br>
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
                                <a href="#" class="delete-btn" data-document-id="{{ $document->id }}">Delete</a>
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


@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-btn').on('click', function(e) {
            e.preventDefault();
            var documentId = $(this).data('document-id');
            $.ajax({
                type: 'POST',
                url: '{{ route('documents.folder.update', ':id') }}'.replace(':id', documentId),
                data: {
                    '_token': '{{ csrf_token() }}',
                    'folder_id': null
                },
                beforeSend: function(response){
                    $('.loader').show();
                },
                success: function(data) {
                    swal("Success","Document Deleted to the folder",'success' ,{
                        button:true,
                        button:"OK",
                        timer:3000,
                    });
                    window.location.reload();
                }
            });
        });
    });
</script>
@endpush