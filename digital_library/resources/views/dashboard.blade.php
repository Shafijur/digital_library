
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/x-icon" href=".img/logo/{{ $logo->img }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashStyle.css">

</head>
<body>
    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Welcome back!</span>
    </div>

    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Header -->
        <div class="header">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="logo lgo">
                    <a href="{{ url('home') }}">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Thesis & Project Repository</span>
                    </a>
                </div>
            </div>
            <div class="user-actions">
                <span class="me-2 d-none d-md-inline">Welcome, <strong id="userDisplayName">Admin</strong></span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="lo_but">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure to logout?')"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
            </div>
        </div>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">

            <div class="menu-item active">
                <a href="{{ url('home') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('users.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('footer_icon.index') }}">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>All Students Profile</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('about_skill.index') }}">
                    <i class="fa-regular fa-clock"></i>
                    <span>All Years</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('first_anim.index') }}">
                    <i class="fa-regular fa-building"></i>
                    <span>Departments</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('about_icon.index') }}">
                    <i class="fa-solid fa-ranking-star"></i>
                    <span>Designation / Rank</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('supplier.index') }}">
                    <i class="fa-solid fa-clock"></i>
                    <span>Session</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('banner_icon.index') }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('cv.index') }}">
                    <i class="fa-solid fa-address-card"></i>
                    <span>Teacher and Admin Profile</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('logo.index') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Logo</span>
                </a>
            </div>




        </div>


        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <div class="dashboard-cards">

            <div class="card card-1 cardgp">
            <a href="{{ route('footer_icon.index') }}">
                <div class="card-title">Total Students Profile</div>
                <div class="card-value">{{ $totalAssets }}</div>
                <div class="card-footer">
                    <span>Click here to see all students profile</span>
                </div>
                <div class="card-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </a>
        </div>

        <div class="card card-2 cardgp">
            <a href="{{ route('users.index') }}">
                <div class="card-title">Total Users</div>
                <div class="card-value">{{ $totalUsers }}</div>
                <div class="card-footer">
                    <span>Click here to see all users</span>
                </div>
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
            </a>
        </div>


            <div class="card card-3 cardgp">

                <a href="{{ route('about_skill.index') }}">

                     <div class="card-title">Total Years</div>
                <div class="card-value">{{ $totalSkills }}</div>
                <div class="card-footer">
                    <span>Click here to see all Years</span>
                </div>
                <div class="card-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>

                </a>

            </div>

            <div class="card card-4 cardgp">

                <a href="{{ route('first_anim.index') }}">
                    <div class="card-title">Total Departments</div>
                    <div class="card-value">{{ $totalFirstAnim }}</div>
                    <div class="card-footer">
                        <span>Click here to see all Departments</span>
                    </div>
                    <div class="card-icon">
                        <i class="fa-regular fa-building"></i>
                    </div>
                </a>

            </div>
            <div class="card card-2 cardgp">
                <a href="{{ route('about_icon.index') }}">
                    <div class="card-title">Total Designation / Rank</div>
                    <div class="card-value">{{ $totalAbouticon }}</div>
                    <div class="card-footer">
                        <span>Click here to see all Designation / Rank</span>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-ranking-star"></i>
                    </div>

                </a>

            </div>
            <div class="card card-4 cardgp">
                <a href="{{ route('banner_icon.index') }}">
                    <div class="card-title">Total Reports</div>
                    <div class="card-value">{{ $totalBannericon }}</div>
                    <div class="card-footer">
                        <span>Click here to see all Reports</span>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </a>
            </div>

            <div class="card card-1 cardgp">
                <a href="{{ route('cv.index') }}">
                    <div class="card-title">Total Teacher and Admin Profile</div>
                    <div class="card-value">{{ $totalCv }}</div>
                    <div class="card-footer">
                        <span>Click here to see all Teacher and Admin Profile</span>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                </a>


            </div>
            <div class="card card-1 cardgp">
                <a href="{{ route('supplier.index') }}">
                    <div class="card-title">Total Session</div>
                    <div class="card-value">{{ $totalSupplier }}</div>
                    <div class="card-footer">
                        <span>Click here to see all Session</span>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </a>


            </div>






            </div>



           {{-- <h2>Total status of students projects</h2>

<div class="dashboard-cards">

    <div class="card card-1 cardgp">
        <div class="card-title">No Review</div>
        <div class="card-value">{{ $noReview }}</div>
        <div class="card-footer">
            <span>Pending projects</span>
        </div>
        <div class="card-icon">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
    </div>

    <div class="card card-2 cardgp">
        <div class="card-title">Bad Review</div>
        <div class="card-value">{{ $badReview }}</div>
        <div class="card-footer">
            <span>Not Approved projects</span>
        </div>
        <div class="card-icon">
            <i class="fa-solid fa-xmark-circle"></i>
        </div>
    </div>

    <div class="card card-4 cardgp">
        <div class="card-title">Good Review</div>
        <div class="card-value">{{ $goodReview }}</div>
        <div class="card-footer">
            <span>Approved projects</span>
        </div>
        <div class="card-icon">
            <i class="fa-solid fa-check-circle"></i>
        </div>
    </div>

</div> --}}


    </div>


    </div>

    <script>
    // DOM Elements
    const dashboard = document.getElementById('dashboard');
    const logoutBtn = document.getElementById('logoutBtn');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('mainContent');
    const searchInput = document.getElementById('searchInput');

    // Logout Functionality
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            // আপনার logout logic here
            alert('Logging out...');
        });
    }

    // Mobile Menu Toggle
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
            sidebarOverlay.classList.toggle('active');
        });
    }

    // Close sidebar when overlay is clicked
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });
    }

    // Search Functionality - Fixed
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const userTable = document.getElementById('userTable');

            if (userTable && userTable.getElementsByTagName('tbody')[0]) {
                const tableRows = userTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

                for (let i = 0; i < tableRows.length; i++) {
                    const row = tableRows[i];
                    const cells = row.getElementsByTagName('td');
                    let found = false;

                    for (let j = 0; j < cells.length - 1; j++) {
                        const cellText = cells[j].textContent.toLowerCase();
                        if (cellText.includes(searchText)) {
                            found = true;
                            break;
                        }
                    }

                    row.style.display = found ? '' : 'none';
                }
            }
        });
    }

    // Menu Item Active State
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            menuItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');

            // Close sidebar on mobile after selection
            if (window.innerWidth < 768) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
            }
        });
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        }
    });
</script>

<script>
    // page load হলে run হবে
    window.addEventListener('DOMContentLoaded', (event) => {
        const msg = document.getElementById('success-message');
        if(msg){
            setTimeout(() => {
                // fade out effect
                msg.style.transition = "opacity 0.5s ease";
                msg.style.opacity = '0';
                // 0.5s পরে completely remove
                setTimeout(() => { msg.remove(); }, 500);
            }, 3000); // 3000ms = 3 seconds
        }
    });
</script>


</body>
</html>

