<div class="dashboard-header">
    <h1>Dashboard</h1>
    <div class="user-info">
        <span id="profile-icon"><i class="fas fa-user-circle" ></i> {{ Auth::user()->username }} </span>
        <div id="profile-dropdown" class="dropdown-content">
            <a href="#"><i class="fas fa-user-cog"></i> Profile Settings</a>
            <a href="#"><i class="fas fa-user-friends"></i> Refer a Friend</a>
            <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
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