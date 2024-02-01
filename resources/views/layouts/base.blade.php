<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">

    {{-- <title>@yield('title')</title> --}}
    <title>Automated Support Activity</title>
    
    <link rel="stylesheet"href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Bootstrap icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    
</head>

<body>


    {{-- <div class="p-4" style="background-color: rgba(43, 0, 117, 0.7); color: rgb(255, 255, 255); text-align: center;">
        <h1><b>Automated Support Activity Web System</b></h1>
    </div> --}}

    <nav class="navbar navbar-expand-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('tab-activity.index') }}"><b>ASA</b></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><b>
                                Activity
                            </b> </a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><b>
                                Point System
                            </b></a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item"
                                    href="{{ route('tab-point-system.index') }}">Merit/Demerit
                                    View All</a>
                            </li>
                            <li><a class="dropdown-item" href="#">For Approval</a></li>
                            <li><a class="dropdown-item" href="#">Approved Merit</a></li>
                            <li><a class="dropdown-item" href="#">Approved Demerit</a></li>
                            <li><a class="dropdown-item" href="#">For Export</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><b>
                                iSupport Services
                            </b> </a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item" href="{{ route('tab-isupport-service.implementation.index') }}">Implementation</a></li>
                            <li><a class="dropdown-item" href="{{ route('tab-isupport-service.maintenance-agreement.index') }}">Maintenance Agreement</a></li>
                            <li><a class="dropdown-item" href="{{ route('tab-isupport-service.project-sign-off.index') }}">Project Sign-off</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>


                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('tab-report.index') }}"><b>Reports</b></a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><b>
                                Certifications
                            </b> </a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><b>
                                Experience Center
                            </b></a>
                        <ul class="dropdown-menu sub-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item account-btn dropdown">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"> 
                            <i class="bi bi-person-fill"></i>
                        </a>

                        <ul class="dropdown-menu my-account-dropdown current-user">
                            <li><a class="dropdown-item" href="#">{{ Auth::user()->name }}</a></li>
                            <li><a class="dropdown-item" href="#">{{ Auth::user()->email }}</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/getlogout">LOG-OUT</a></li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer">
        <div class="mt-5 p-3 bg-dark text-white text-center fixed-bottom">
            <p class="mb-0">© 2023 Copyright MSI-ECS Phils. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
