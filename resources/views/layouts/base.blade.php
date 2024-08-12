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
    {{-- <nav class="navbar navbar-expand-sm" >
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('tab-activity.index') }}"><b>ASA</b></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav gap-4 me-auto mb-2 mb-lg-0">
                    <div class="indicator"></div>
                    <li class="nav-item dropdown " >
                        <a class="nav-link dropdown-toggle {{'tab-activity' == request()->path() || 'tab-activity/act-completion-accept' == request()->path() ? 'active' : ''}}" href="#" role="button" data-bs-toggle="collapse" id="activity"
                            aria-expanded="false"><b>
                                <i class="bi bi-file-earmark-text-fill h6"  ></i> Activity
                            </b> </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item  {{'tab-activity' == request()->path() ? 'active' : ''}}" href="{{ route('tab-activity.index') }}">Activity Reports</a></li>
                            <li><a class="dropdown-item {{'tab-activity/act-completion-accept' == request()->path() ? 'active' : ''}}" href="{{ route('tab-activity-completion-acceptance.index') }}">Activity Completion Acceptance</a></li>
                        </ul>
                    </li>




                    <li class="nav-item " >
                        <a class="nav-link {{'tab-point-system/merit-demerit' == request()->path() ? 'active' : ''}}" href="{{ route('tab-point-system.index') }}" id="pointSystem"><b><i class="bi bi-star-fill h6"></i> Point System</b></a>
                    </li>

                    <li class="nav-item dropdown ">
                        <a class="nav-link dropdown-toggle {{'tab-isupport-service/implementation' == request()->path() || 'tab-isupport-service/maintenance-agreement' == request()->path() ? 'active' : '' || 'tab-isupport-service/project-sign-off' == request()->path() ? 'active' : ''}}" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false" id="iSupport" ><b>
                                <i class="bi bi-inboxes-fill h6"></i></i> iSupport Services
                            </b> </a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item {{'tab-isupport-service/implementation' == request()->path() ? 'active' : ''}}"
                                    href="{{ route('tab-isupport-service.implementation.index') }}">Implementation</a>
                            </li>
                            <li><a class="dropdown-item {{'tab-isupport-service/maintenance-agreement' == request()->path() ? 'active' : ''}}"
                                    href="{{ route('tab-isupport-service.maintenance-agreement.index') }}">Maintenance
                                    Agreement</a></li>
                            <li><a class="dropdown-item {{'tab-isupport-service/project-sign-off' == request()->path() ? 'active' : ''}}"
                                    href="{{ route('tab-isupport-service.project-sign-off.index') }}">Project
                                    Sign-off</a></li>
                        </ul>
                    </li>


                    <li class="nav-item ">
                        <a class="nav-link {{'tab-report/index' == request()->path() ? 'active' : ''}}" id="report" href="{{ route('tab-report.index') }}"><i class="bi bi-bar-chart-line-fill h6"></i><b> Reports</b></a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link {{'tab-manday/index' == request()->path() ? 'active' : ''}}" id="manday" href="{{ route('tab-manday.index') }}"><i class="bi bi-clock-history h4"></i><b> Manday</b></a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link {{'tab-certifications/certifications' == request()->path() ? 'active' : ''}}" id="certification"
                            href="{{ route('tab-certifications.certification') }}"><b><i class="bi bi-mortarboard-fill h6"  ></i> Certifications</b></a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link {{'tab-experience-center/experience-center' == request()->path() ? 'active' : ''}}" id="experienceCenter" href="{{ route('tab-experience-center.experience-center') }}"><i class="bi bi-briefcase-fill h6"></i><b> Experience
                                Center
                            </b></a>
                    </li>

                    </li>

                </ul>

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item account-btn dropdown">

                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false" style="font-size: 13px;">
                            <i class="bi bi-person-circle" style="font-size: 15px; margin-right: 5px;"></i> Hi, {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu my-account-dropdown current-user">
                            <li><a class="dropdown-item" href="#">{{ Auth::user()->email }}</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/getlogout">LOG-OUT <i class="bi bi-box-arrow-right" style="font-size: 20px"></i></a></li>
                        </ul>
                    </li>

                </ul>

            </div>
        </div>
    </nav> --}}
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

    {{-- <footer class="footer">
        <div class="mt-5 p-3 bg-dark text-white text-center fixed-bottom">
            <p class="mb-0">© 2024 Copyright VST-ECS Phils. All rights reserved.</p>
        </div>
    </footer> --}}

    <!-- Include your script.js file -->
<script src="{{ asset('assets/tab-layout/stylebase_script.js') }}"></script>
</body>

</html>
