<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">

    {{-- <title>@yield('title')</title> --}}
    <title>Automated Support Activity</title>

    <link
        rel="stylesheet"href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Bootstrap icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">

    <!-- Sweet Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
    <div class="wrapper">
        <nav>
            <ul>
                <li>
                    <div class="nav-logo-container">
                        <a href="{{ route('tab-activity.index') }}" class="flex">
                            <span>ASA</span>
                        </a>
                    </div>

                </li>
                <li>
                    <a class="nav-item {{ 'tab-activity' == request()->path() || 'tab-activity/act-completion-accept' == request()->path() ? 'active' : '' }}"
                        href="#">
                        <i class="bi bi-house-door-fill" style="color: #6f42c1"></i>Activity
                    </a>
                </li>
                <li>
                    <a class="nav-item {{ 'tab-point-system/merit-demerit' == request()->path() ? 'active' : '' }}"
                        href="{{ route('tab-point-system.index') }}" id="pointSystem">
                        <i class="bi bi-star-fill" style="color: #ffc107"></i>Point System
                    </a>
                </li>
                <li>
                    <a class="nav-item dropdown-toggle {{ ('tab-isupport-service/implementation' == request()->path() || 'tab-isupport-service/maintenance-agreement' == request()->path() ? 'active' : '' || 'tab-isupport-service/project-sign-off' == request()->path()) ? 'active' : '' }}"
                        href="#" id="iSupport">
                        <i class="bi bi-inboxes-fill" style="color: #dc3545"></i></i>iSupport Services
                    </a>
                </li>
                <li>
                    <a class="nav-item {{ 'tab-report/index' == request()->path() ? 'active' : '' }}"
                        href="{{ route('tab-report.index') }}" id="report">
                        <i class="bi bi-bar-chart-line-fill" style="color: #e83e8c"></i>Reports
                    </a>
                </li>
                <li>
                    <a class="nav-item {{ 'tab-certifications/certifications' == request()->path() ? 'active' : '' }}"
                        href="{{ route('tab-certifications.certification') }}" id="certification">
                        <i class="bi bi-mortarboard-fill" style="color: #20c997"></i>Certifications
                    </a>
                </li>
                <li>
                    <a class="nav-item {{ 'tab-experience-center/experience-center' == request()->path() ? 'active' : '' }}"
                        href="{{ route('tab-experience-center.experience-center') }}" id="experienceCenter">
                        <i class="bi bi-briefcase-fill" style="color: #28a745"></i>Experience Center
                    </a>
                </li>

                {{-- Dissabled for future use --}}
                {{-- <li class="nav-item ">
                    <a class="nav-link {{'tab-manday/index' == request()->path() ? 'active' : ''}}" id="manday" href="{{ route('tab-manday.index') }}"><i class="bi bi-clock-history h4"></i><b> Manday</b></a>
                </li> --}}

                <li>
                    <span class="nav-item-username">
                        <i class="bi bi-person-fill" style="color: #adb5bd"></i>
                        {{ Auth::user()->name }}
                    </span>
                </li>

                <li>
                    <a class="nav-item" href="/getlogout">
                        <i class="bi bi-door-closed-fill" style="color: #dc3545"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </nav>

        <main>
            @yield('content')
        </main>
    </div>

    <!-- Include your script.js file -->
<script src="{{ asset('assets/tab-layout/stylebase_script.js') }}"></script>
</body>

</html>
