    <div class="layout">
        <div class="sidebar">
            <a href="{{ route('user.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="{{ route('document.index') }}"><i class="fas fa-file-alt"></i> Documents</a>
            <a href="{{ route('folders.index') }}"><i class="fas fa-folder"></i> Folders</a>
            <a href="{{ route('template') }}"><i class="fas fa-copy"></i> Templates</a>
            <a href="{{ route('trash') }}"><i class="fas fa-trash-alt"></i> Trash</a>
            <a href="{{ route('account') }}"><i class="fas fa-user-circle"></i> Account</a>
            <div class="strt-btn">
                <a href="http://localhost:8000/document/add-signature"><button class="start-now">+ START NOW</button></a>
            </div>
            
        </div>
