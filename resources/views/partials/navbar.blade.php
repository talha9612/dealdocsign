<div class="dashboard-header">
    <h1>Dashboard</h1>
    <div class="user-info">
        <div >
            <div id="profile-icon" style="margin-left: -35px;">
                <span >
                    @if (!empty(auth()->user()->profile_pic))
                    <img style="height: 30px;  border-radius: 100%;" src="{{ asset('storage/profile_pics/'.auth()->user()->profile_pic) }}" alt="">
                    @else
                    <i class="fas fa-user-circle" ></i>
                    @endif
                     </span>
            </div>
                 <div style="margin-top: -26px;">
                 <span>{{ Auth::user()->username }} </span>
                 </div>
        </div>
        <div id="profile-dropdown" class="dropdown-content">
            <a href="#"><i class="fas fa-user-cog"></i> Profile Settings</a>
            <a href="#"><i class="fas fa-user-friends"></i> Refer a Friend</a>
            <a href="javscript:;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> 
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <p style="margin-left: 33px; margin-top: -18px;">Logout</p></a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    const profileIcon = document.getElementById('profile-icon');
    const dropdown = document.getElementById('profile-dropdown');

    profileIcon.addEventListener('click', () => {
        dropdown.classList.toggle('show');
    });

    // Close the dropdown if the user clicks outside of it
    window.addEventListener('click', (event) => {
        if (!event.target.matches('#profile-icon')) {
            if (dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        }
    });
});

</script>