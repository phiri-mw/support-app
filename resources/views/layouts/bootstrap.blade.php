<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Support App'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-headset me-1"></i> Support Desk
            </a>

            <button class="navbar-toggler" type="button" id="navbarTogglerBtn">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                    {{-- Left Side: Department Badge for Department Owners --}}
                    <ul class="navbar-nav me-auto">
                        @if(auth()->user()->isDepartmentOwner() && auth()->user()->department)
                            <li class="nav-item">
                                <span class="navbar-text text-info small fw-semibold">
                                    <i class="bi bi-building me-1"></i> {{ auth()->user()->department->name }}
                                </span>
                            </li>
                        @endif
                    </ul>

                    {{-- Right Side: User Initials Avatar Dropdown --}}
                    @php
                        $nameParts = explode(' ', trim(auth()->user()->name));
                        $initials = strtoupper(
                            substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr(end($nameParts), 0, 1) : '')
                        );
                    @endphp

                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdownBtn" role="button">
                                <span class="rounded-circle bg-primary text-white fw-bold d-inline-flex align-items-center justify-content-center"
                                      style="width: 34px; height: 34px; font-size: 0.85rem;">
                                    {{ $initials }}
                                </span>
                                <span class="d-lg-none">{{ auth()->user()->name }}</span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow" id="userDropdownMenu">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Role: <span class="badge bg-secondary">{{ auth()->user()->role->name ?? 'user' }}</span>
                                    </div>
                                </li>

                                {{-- Put My Tickets & Submit Ticket inside Initials dropdown for Admin & Department Owners --}}
                                @if(auth()->user()->isAdmin() || auth()->user()->isDepartmentOwner())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('tickets.index') }}">
                                            <i class="bi bi-ticket-detailed me-2"></i> My Tickets
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('tickets.create') }}">
                                            <i class="bi bi-plus-circle me-2"></i> Submit Ticket
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                {{-- Logout inside Initials dropdown for ALL users --}}
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Role-Specific Action Pills Bar --}}
    @auth
    <div class="bg-white border-bottom mb-4 py-2 shadow-sm">
        <div class="container">
            <ul class="nav nav-pills nav-sm gap-1">
                {{-- 1. Regular Users ONLY see My Tickets & Submit Ticket here --}}
                @if(! auth()->user()->isAdmin() && ! auth()->user()->isDepartmentOwner())
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('tickets.index') ? 'active' : 'text-dark' }}"
                           href="{{ route('tickets.index') }}">
                            <i class="bi bi-ticket-detailed me-1"></i> My Tickets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('tickets.create') ? 'active' : 'text-dark' }}"
                           href="{{ route('tickets.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Submit Ticket
                        </a>
                    </li>
                @endif

                {{-- 2. Department Owners see their Department Capabilities here --}}
                @if(auth()->user()->isDepartmentOwner())
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('department.tickets.*') ? 'active' : 'text-dark' }}"
                           href="{{ route('department.tickets.index') }}">
                            <i class="bi bi-inbox me-1"></i> Department Queue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('department.categories.index') ? 'active' : 'text-dark' }}"
                           href="{{ route('department.categories.index') }}">
                            <i class="bi bi-tags me-1"></i> Manage Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('department.categories.create') ? 'active' : 'text-dark' }}"
                           href="{{ route('department.categories.create') }}">
                            <i class="bi bi-folder-plus me-1"></i> New Category
                        </a>
                    </li>
                @endif

                {{-- 3. Admins see their Admin Capabilities here --}}
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('admin.departments.index') ? 'active' : 'text-dark' }}"
                           href="{{ route('admin.departments.index') }}">
                            <i class="bi bi-building me-1"></i> Departments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('admin.departments.create') ? 'active' : 'text-dark' }}"
                           href="{{ route('admin.departments.create') }}">
                            <i class="bi bi-building-add me-1"></i> New Department
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('admin.roles.*') ? 'active' : 'text-dark' }}"
                           href="{{ route('admin.roles.index') }}">
                            <i class="bi bi-shield-lock me-1"></i> Roles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 {{ request()->routeIs('admin.users.*') ? 'active' : 'text-dark' }}"
                           href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-1"></i> Assign User Roles
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
    @endauth

    <main class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            </div>
        @endif

        @yield('content')
    </main>

<script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggler = document.getElementById('navbarTogglerBtn');
            const navbar = document.getElementById('mainNavbar');
            if (toggler && navbar) {
                toggler.addEventListener('click', () => navbar.classList.toggle('show'));
            }

            const dropBtn = document.getElementById('userDropdownBtn');
            const dropMenu = document.getElementById('userDropdownMenu');
            if (dropBtn && dropMenu) {
                dropBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropMenu.classList.toggle('show');
                });
                document.addEventListener('click', () => dropMenu.classList.remove('show'));
            }
        });
</script>
</body>
</html>
