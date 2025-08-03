    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('students.index') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('assets/img/IMG_Logo.png') }}" alt="">
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">
                    <span>Hai, <b>Bayu Iswandi</b></span>
                </li>
            </ul>
        </nav>

    </header><!-- End Header -->



    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link collapsed" asp-controller="Dashboard" asp-action="Index">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="{{ route('students.index') }}">
                <i class="bi bi-person-fill"></i>
                <span>Student</span>
            </a>
        </li>

    </ul>

    </aside><!-- End Sidebar-->