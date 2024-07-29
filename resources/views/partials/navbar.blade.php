<style>
    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
    }

    .dropdown-content.show {
        display: block;
    }
    
</style>

<div class="dashboard-header">
    <h1>Dashboard</h1>
    <div class="user-info">
        <div>
            <div id="profile-icon">
                <span>
                    @if (!empty(auth()->user()->profile_pic))
                        <img style="margin-left: -35px; height: 30px; border-radius: 100%; width:30px; object-fit:cover;"
                             src="{{ asset('storage/profile_pics/' . auth()->user()->profile_pic) }}" alt="">
                        <div style="margin-top: -26px;">
                            <span>{{ Auth::user()->username }}</span>
                        </div>
                    @else
                        <i class="fas fa-user-circle"></i>
                        <div style="margin-top: -26px;">
                            <span>{{ Auth::user()->username }}</span>
                        </div>
                    @endif
                </span>
            </div>
        </div>
        <div id="profile-dropdown" class="dropdown-content">
            <a href="http://localhost:8000/account"><i class="fas fa-user-cog"></i> Profile Settings</a>
            <a href="#"><i class="fas fa-user-friends"></i> Refer a Friend</a>
            <a href="javascript:;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <p style="margin-left: 33px; margin-top: -18px;">Logout</p>
            </a>
        </div>
    </div>
</div>
<!-- Modal for Refer a Friend -->
<div id="refer-modal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Refer a Friend</h2>
        <form id="refer-form">
            <label for="email">Friend's Email:</label>
            <input type="email" id="friend-email" name="email" placeholder="Enter your friend's email" required>
            <button type="submit">Send Invitation</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
    const profileIcon = document.getElementById('profile-icon');
    const dropdown = document.getElementById('profile-dropdown');

    // Toggle dropdown visibility on profile icon click
    profileIcon.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent the click event from propagating to the window
        dropdown.classList.toggle('show');
    });

    // Close the dropdown if the user clicks outside of it
    window.addEventListener('click', (event) => {
        if (!profileIcon.contains(event.target)) { 
            // Checks if the click is outside the profile icon
            dropdown.classList.remove('show');
        }
    });
});

</script>