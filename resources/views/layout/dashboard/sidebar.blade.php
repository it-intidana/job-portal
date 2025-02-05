<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- LOGO -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('dashboard')}}">
        <div class="sidebar-brand-icon rotate-n-15">
            <!-- Logo kecil untuk sidebar yang dikecilkan -->
            <img id="logo-small" src="{{ asset('images/favicon.ico') }}" alt="logo-intidana" class="img-fluid"
                style="height: 50px; display: none;">
        </div>
        <div class="sidebar-brand-text mx-3">
            <!-- Logo besar untuk sidebar yang diperlebar -->
            <img id="logo-large" src="{{ asset('images/logo-intidana.png') }}" alt="logo-intidana" class="img-fluid">
        </div>
    </a>
    <!-- SIDEBAR TOGGLE -->
    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
    <!-- DASHBOARD -->
    <hr class="sidebar-divider my-0">
    <li class="nav-item">
        <a class="nav-link" href="{{route('dashboard')}}">
            <i class="fas fa-solid fa-house"></i>
            <span>Dashboard</span></a>
    </li>
    <!-- JOB -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        JOB
    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-solid fa-briefcase"></i>
            <span>Job</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Components:</h6>
                <a class="collapse-item" href="{{route('job.list')}}">Job List</a>
                <a class="collapse-item" href="cards.html">Cards</a>
            </div>
        </div>
    </li>
    <!-- REPORT -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Report
    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
            aria-controls="collapsePages">
            <i class="fas fa-fw fa-solid fa-file"></i>
            <span>Report</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Login Screens:</h6>
                <a class="collapse-item" href="login.html">Login</a>
                <a class="collapse-item" href="register.html">Register</a>
                <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Other Pages:</h6>
                <a class="collapse-item" href="404.html">404 Page</a>
                <a class="collapse-item" href="blank.html">Blank Page</a>
            </div>
        </div>
    </li>
    <!-- MASTER -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Master
    </div>
    <li class="nav-item">
        <a class="nav-link" href="{{route('user.profile')}}">
            <i class="fas fa-fw fa-solid fa-user"></i>
            <span>Profile</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('user.list')}}">
            <i class="fas fa-fw fa-solid fa-users"></i>
            <span>User</span></a>
    </li>
    <!-- LOG OUT -->
    <hr class="sidebar-divider d-none d-md-block">
    <li class="nav-item">
        <form id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link nav-link" style="cursor: pointer;">
                <i class="fas fa-fw fa-solid fa-arrow-right-from-bracket"></i>
                <span>Log Out</span>
            </button>
        </form>
    </li>
</ul>