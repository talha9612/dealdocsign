@extends('layouts.app')
@push('title')
    Template
@endpush
@section('content')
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

@endsection
@push('scripts')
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
@endpush