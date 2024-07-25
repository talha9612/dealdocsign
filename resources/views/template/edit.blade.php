@extends('layouts.app')
@push('title')
    Create Template
@endpush
@push('styles')
    <link href='https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css' rel='stylesheet'
        type='text/css' />
@endpush
@section('content')
    <form method="POST" action="{{ route('updateTemplate',$template->primary_id) }}">
        @csrf
        <div>
            <label for="">Name</label>
            <input type="text" class="" name="name" value="{{ $template->name }}">
        </div>
        <div id="tinyMc">{!! $template->content !!}</div>
        <input type="hidden" name="content" id="content">
        <button style="margin-top: 20px;" class="btn btn-primary" type="submit">Save</button>
    </form>
@endsection
@push('scripts')
    <script type='text/javascript' src='https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js'>
    </script>
    <script>
        var editor = new FroalaEditor('#tinyMc', {
            events: {
                'contentChanged': function () {
                    var content = editor.html.get();
                    document.getElementById('content').value = content;
                }
            }
        });
    </script>
@endpush