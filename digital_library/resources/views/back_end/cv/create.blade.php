<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- <link rel="stylesheet" href="css/dashStyle.css"> --}}
    <link rel="stylesheet" href="{{ asset('css/dashStyle.css') }}">

</head>
<body>

    <!-- Dashboard -->
    <div id="dashboard" class="dashboard">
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

    <h3>Teacher and Admin Profile create</h3>

    <form action="{{ route('cv.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Teacher ID</label>
            <input type="text" name="teacher_id" class="form-control" required>
        </div>
        {{-- <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <input type="text" name="t_name" class="form-control" required>
        </div> --}}
        <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <input type="text" name="t_name" class="form-control"
                value="{{ auth()->user()->name }}" readonly>
        </div>



                            <div class="col-md-6 mb-3">
                                <label>Department</label>
                                <select name="depart" class="form-control" required>
                                    <option value="">Select Department</option>
                                    @foreach ($depart as $departs)
                                    <option value="{{ $departs->title }}">
                                        {{ $departs->title }}
                                    </option>


                                    @endforeach

                                </select>
                            </div>


                            <div class="col-md-6 mb-3">
                                <label>Started Year</label>
                                <select name="start_year" class="form-control" required>
                                    <option value="">Select Year</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->title }}">
                                        {{ $category->title }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        {{-- <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="t_email" class="form-control" required>
        </div> --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="t_email" class="form-control"
                value="{{ auth()->user()->email }}" readonly>
        </div>


                            <div class="col-md-6 mb-3">
                                <label>Designation / Rank</label>
                                <select name="level" class="form-control" required>
                                    <option value="">Select Designation / Rank</option>
                                    @foreach ($locas as $locass)
                                    <option value="{{ $locass->title }}">
                                        {{ $locass->title }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
        {{-- <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" name="role" class="form-control" required>
        </div> --}}
        {{-- <div class="mb-3">
            <label class="form-label">Updated Date</label>
            <input type="text" name="up_date" class="form-control" required>
        </div> --}}
        <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" name="role" class="form-control"
                value="{{ auth()->user()->role == 1 ? 'Admin' : (auth()->user()->role == 2 ? 'Teacher' : '') }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Updated Date</label>
            <input type="text" name="up_date" class="form-control"
                value="{{ date('d-m-Y') }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload PDF</label>
            <input type="file" name="cvt" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Upload</button>
        <a href="{{ route('cv.index') }}" class="btn btn-secondary">Back</a>
    </form>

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
</body>
</html>
