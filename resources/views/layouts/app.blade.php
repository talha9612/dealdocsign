@include('layouts.links')
@include('layouts.navbar')
<div class="container-fluid">
    <div class="row">
        @include('layouts.sidebar')
        <main>
            <div class="mt-4"></div>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Show Error Message -->
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            @yield('content')
        </main>
    </div>
</div>
</div>
@include('layouts.footer')
