<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Internship Matching System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    @php($currentUser = auth()->user())
    @php($unread = $currentUser ? $currentUser->notifications()->where('is_read', false)->count() : 0)
    @php($languages = ['en' => 'English', 'am' => 'አማርኛ', 'om' => 'Afaan Oromoo'])

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid px-3 px-lg-4">
            @auth
                <button class="btn btn-sm btn-outline-light d-lg-none me-2" type="button" id="sidebarToggle" aria-label="{{ __('Toggle navigation') }}">
                    <i class="bi bi-list"></i>
                </button>
            @endauth
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-mortarboard-fill me-1"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link text-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-translate me-1"></i>{{ $languages[app()->getLocale()] ?? 'English' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @foreach($languages as $code => $label)
                                <li>
                                    <a class="dropdown-item {{ app()->getLocale() === $code ? 'active' : '' }}"
                                       href="{{ route('language.switch', $code) }}"
                                       hreflang="{{ $code }}"
                                       lang="{{ $code }}">
                                        {{ $label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link text-light position-relative" href="{{ route('notifications') }}" title="{{ __('Notifications') }}">
                                <i class="bi bi-bell"></i>
                                @if($unread > 0)
                                    <span class="badge rounded-pill bg-danger">{{ $unread }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-light">
                                <i class="bi bi-person-circle me-1"></i>{{ $currentUser->name }}
                                <span class="badge bg-light text-dark ms-1">{{ __(ucfirst($currentUser->role)) }}</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link text-light p-0">
                                    <i class="bi bi-box-arrow-right me-1"></i>{{ __('Logout') }}
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-light" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="app-shell">
        @auth
            <aside class="sidebar" id="appSidebar">
                <div class="sidebar-inner">
                    <div class="sidebar-heading">{{ __('Main Menu') }}</div>
                    <ul class="sidebar-nav">
                        @if($currentUser->role === 'admin')
                            <li><a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i><span>{{ __('Dashboard') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.companies') ? 'active' : '' }}" href="{{ route('admin.companies') }}"><i class="bi bi-buildings"></i><span>{{ __('Companies') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="bi bi-people"></i><span>{{ __('Users') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.skills') ? 'active' : '' }}" href="{{ route('admin.skills') }}"><i class="bi bi-tags"></i><span>{{ __('Skills') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.placements') ? 'active' : '' }}" href="{{ route('admin.placements') }}"><i class="bi bi-briefcase"></i><span>{{ __('Placements') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.evaluations') ? 'active' : '' }}" href="{{ route('admin.evaluations') }}"><i class="bi bi-clipboard-check"></i><span>{{ __('Evaluations') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.announcements') ? 'active' : '' }}" href="{{ route('admin.announcements') }}"><i class="bi bi-megaphone"></i><span>{{ __('Announcements') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="bi bi-graph-up"></i><span>{{ __('Reports') }}</span></a></li>
                        @elseif($currentUser->role === 'student')
                            <li><a class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}"><i class="bi bi-speedometer2"></i><span>{{ __('Dashboard') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('student.internships', 'student.internship.detail') ? 'active' : '' }}" href="{{ route('student.internships') }}"><i class="bi bi-search"></i><span>{{ __('Browse Internships') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('student.applications') ? 'active' : '' }}" href="{{ route('student.applications') }}"><i class="bi bi-file-earmark-text"></i><span>{{ __('My Applications') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('student.logbook') ? 'active' : '' }}" href="{{ route('student.logbook') }}"><i class="bi bi-journal-text"></i><span>{{ __('Logbook') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('student.profile') ? 'active' : '' }}" href="{{ route('student.profile') }}"><i class="bi bi-person-gear"></i><span>{{ __('My Profile') }}</span></a></li>
                        @elseif($currentUser->role === 'company')
                            <li><a class="{{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}"><i class="bi bi-speedometer2"></i><span>{{ __('Dashboard') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('company.internships.*') ? 'active' : '' }}" href="{{ route('company.internships.index') }}"><i class="bi bi-briefcase"></i><span>{{ __('My Internships') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('company.profile') ? 'active' : '' }}" href="{{ route('company.profile') }}"><i class="bi bi-building-gear"></i><span>{{ __('Company Profile') }}</span></a></li>
                        @elseif($currentUser->role === 'supervisor')
                            <li><a class="{{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}" href="{{ route('supervisor.dashboard') }}"><i class="bi bi-speedometer2"></i><span>{{ __('Dashboard') }}</span></a></li>
                            <li><a class="{{ request()->routeIs('supervisor.students', 'supervisor.logbook', 'supervisor.placements.*') ? 'active' : '' }}" href="{{ route('supervisor.students') }}"><i class="bi bi-people"></i><span>{{ __('My Students') }}</span></a></li>
                        @endif
                    </ul>

                    <div class="sidebar-heading">{{ __('Account') }}</div>
                    <ul class="sidebar-nav">
                        <li>
                            <a class="{{ request()->routeIs('notifications') ? 'active' : '' }}" href="{{ route('notifications') }}">
                                <i class="bi bi-bell"></i><span>{{ __('Notifications') }}</span>
                                @if($unread > 0)
                                    <span class="badge bg-danger ms-auto">{{ $unread }}</span>
                                @endif
                            </a>
                        </li>
                        @if($currentUser->role !== 'admin')
                        <li>
                            <a class="{{ request()->routeIs('announcements') ? 'active' : '' }}" href="{{ route('announcements') }}">
                                <i class="bi bi-megaphone"></i><span>{{ __('Announcements') }}</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </aside>
        @endauth

        <main class="app-main">
            <div class="{{ auth()->check() ? 'container-fluid' : 'container' }} py-4 px-3 px-lg-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <footer class="footer mt-auto py-3 bg-light">
        <div class="container-fluid px-3 px-lg-4 text-center">
            <span class="text-muted">&copy; {{ date('Y') }} {{ config('app.name') }}</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var toggle = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('appSidebar');
            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
