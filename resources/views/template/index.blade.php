@extends('layouts.app')
@push('title')
    Template
@endpush
@section('content')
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
top: 18px;
    padding-top: 20px;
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
    <div class="container">
        <div style="float: right; margin-bottom: 10px;">
            {{-- <a href="{{ route('createTemplate') }}" class="btn btn-primary">Template</a> --}}
        </div>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $index=>$template)
                <tr>
                    <td>{{ ++$index }}</td>
                    <td>{{ $template->name }}</td>
                    <td>
                        <a href="{{ route('viewTemplate', $template->primary_id) }}"><i style="color: rgb(46, 188, 188);" class="fa fa-eye"></i></a>
                        @if(Auth::check() && Auth::user()->id == $template->user_id)
                            &nbsp;|&nbsp;
                            <a href="{{ route('editTemplate', $template->primary_id) }}"><i style="color: rgb(55, 155, 55);" class="fa fa-edit"></i></a>
                            &nbsp;|&nbsp;
                            <a href="{{ route('deleteTemplate', $template->primary_id) }}" onclick="return confirm('Are you sure you want to delete this template?')"><i style="color: red;" class="fa fa-trash"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                    <td colspan="3" style="text-align: center;">No Template Found!</td>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection
@push('scripts')

@endpush
