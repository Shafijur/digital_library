<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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


            <div class="table-container">
                <div class="table-header">
                    <h4>Student Details</h4>
                    <ul>
                        <li><strong>Student ID:</strong> {{ $asset->a_id }}</li>
                        <li><strong>Student Name:</strong> {{ $asset->a_name }}</li>
                        <li><strong>Department:</strong> {{ $asset->dep }}</li>
                        <li><strong>Student Email:</strong> {{ $asset->email }}</li>
                        <li><strong>Student Phone:</strong> {{ $asset->phone }}</li>
                        <li><strong>Student Session:</strong> {{ $asset->suplay }}</li>
                    </ul>

                </div>


                <form action="{{ route('asset.history.store') }}" method="POST" enctype="multipart/form-data">

                @csrf
                <input type="hidden" name="asset_id" value="{{ $asset->id }}">

                <div class="row">
                    {{-- <div class="col-md-4 mb-2">
                        <label>Submited Date</label>
                        <input type="date" name="service_date" class="form-control" required>
                    </div> --}}
                    <div class="col-md-4 mb-2">
                        <label>Submited Date</label>
                        <input type="date"
                            name="service_date"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required
                            readonly>
                    </div>


                    <div class="col-md-4 mb-2">
                        <label>Subject name</label>
                        <input type="text" name="service_by" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Project Name</label>
                        <input type="text" name="problem" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Workflow</label>
                        <input type="text" name="action_taken" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="form-label">Upload PDF</label>
                        <input type="file" name="notes" class="form-control" required>
                    </div>


                    {{-- <div class="col-md-6 mb-2">
                        <label>Next Service Date</label>
                        <input type="date" name="next_service_date" class="form-control">
                    </div> --}}
                </div>
                @if(auth()->user()->role != 2)
                <button class="btn btn-success">+ Project Upload</button>
                @else
                    <button class="btn btn-danger"><span class="text-muted">No Student</span></button>
                @endif
                <a href="{{ route('footer_icon.index') }}" class="btn btn-secondary">Back to List</a>
                </form>

            </div>
            <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search ...">
                    </div>
                    @if (session('success'))
                    <div id="success-message" class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
            <table id="userTable" class="table table-bordered mt-4">

            <thead>
            <tr>
                <th>ID</th>
                <th>Submited Date</th>
                <th>Subject name</th>
                <th>Project Name</th>
                <th>Workflow</th>
                <th>Project PDF</th>
                <th>Status</th>
                <th>Teacher Review</th>
                <th>Mark</th>
                <th>Review Date</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($histories as $history)
            <tr>
                <td>{{ $history->id }}</td>
                <td>{{ $history->service_date }}</td>
                <td>{{ $history->service_by }}</td>
                <td>{{ $history->problem }}</td>
                <td>{{ $history->action_taken }}</td>
                <td>
                    <embed src="{{ asset('.img/st_project/'.$history->notes) }}"
                        type="application/pdf"
                        width="150"
                        height="150">
                    <br>
                    <a href="{{ asset('.img/st_project/'.$history->notes) }}" target="_blank">
                        Open Full PDF
                    </a>
                </td>
                {{-- <td>{{ $history->status ?? 'Pending' }}</td> --}}
                {{-- <td>
                    @if(auth()->user()->role == 3)
                        @if($history->status == 'Pending')
                            <form action="{{ route('asset.history.status.update', $history->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="Pending" selected disabled>Pending</option>
                                    <option value="Approve">Approve</option>
                                    <option value="Not Approve">Not Approve</option>
                                </select>
                            </form>
                        @else
                            {{ $history->status }}
                        @endif
                    @else
                        {{ $history->status ?? 'Pending' }}
                    @endif
                </td> --}}
                <td>
                    {{ $history->status ?? 'Pending' }}
                </td>

                <td>{{ $history->review }}</td>
                <td>{{ $history->mark }}</td>

                <td>{{ $history->next_service_date ?? '-' }}</td>

                {{-- <td class="d-flex">

                    @if(auth()->user()->role != 2)

                        @if(is_null($history->review))
                            <form action="{{ route('asset.history.delete') }}" method="POST" class="me-1">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $history->id }}">
                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm me-1" disabled>
                                You got review, no change
                            </button>
                        @endif

                    @else
                        <button class="btn btn-secondary btn-sm me-1" disabled>
                            No Student
                        </button>
                    @endif


                    @if(auth()->user()->role != 3)
                        <a href="{{ route('asset.history.review.edit', $history->id) }}"
                        class="btn btn-warning btn-sm">
                            Review
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>
                            No Teacher
                        </button>
                    @endif

                </td> --}}

{{-- <td class="d-flex">

    @if(auth()->user()->role == 1 || auth()->user()->role != 2)
        <form action="{{ route('asset.history.delete') }}" method="POST" class="me-1">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" value="{{ $history->id }}">
            <button class="btn btn-danger btn-sm">
                Delete
            </button>
        </form>
    @else
        <button class="btn btn-secondary btn-sm me-1" disabled>
            No Student
        </button>
    @endif

    @if(auth()->user()->role == 1)
        <a href="{{ route('asset.history.review.edit', $history->id) }}"
           class="btn btn-warning btn-sm me-1">
            Review
        </a>
    @elseif(auth()->user()->role != 2)
        <button class="btn btn-secondary btn-sm me-1" disabled>
            No Teacher
        </button>
    @else
        <a href="{{ route('asset.history.review.edit', $history->id) }}"
           class="btn btn-warning btn-sm me-1">
            Review
        </a>
    @endif

</td> --}}


<td class="d-flex">

    {{-- DELETE BUTTON --}}
    @if(auth()->user()->role == 1)
        {{-- Admin: সবসময় delete চালু --}}
        <form action="{{ route('asset.history.delete') }}" method="POST" class="me-1">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" value="{{ $history->id }}">
            <button class="btn btn-danger btn-sm">
                Delete
            </button>
        </form>

    @elseif(auth()->user()->role == 2)
        {{-- Teacher: সবসময় delete OFF --}}
        <button class="btn btn-secondary btn-sm me-1" disabled>
            No Delete
        </button>

    @elseif(auth()->user()->role == 3)
        {{-- Student --}}
        @if(is_null($history->review))
            {{-- Teacher review দেয়নি, student delete চালু --}}
            <form action="{{ route('asset.history.delete') }}" method="POST" class="me-1">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" value="{{ $history->id }}">
                <button class="btn btn-danger btn-sm">
                    Delete
                </button>
            </form>
        @else
            {{-- Teacher review দিয়েছে, student delete OFF --}}
            <button class="btn btn-secondary btn-sm me-1" disabled>
                You got review, no change
            </button>
        @endif
    @endif

    {{-- REVIEW BUTTON --}}
    @if(auth()->user()->role == 1)
        {{-- Admin সবসময় review --}}
        <a href="{{ route('asset.history.review.edit', $history->id) }}"
           class="btn btn-warning btn-sm me-1">
            Review
        </a>

    @elseif(auth()->user()->role == 2)
        {{-- Teacher সবসময় review --}}
        <a href="{{ route('asset.history.review.edit', $history->id) }}"
           class="btn btn-warning btn-sm me-1">
            Review
        </a>

    @elseif(auth()->user()->role == 3)
        {{-- Student সবসময় OFF --}}
        <button class="btn btn-secondary btn-sm me-1" disabled>
            No Review
        </button>
    @endif

</td>




            </tr>
            @endforeach
            </tbody>
            </table>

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
