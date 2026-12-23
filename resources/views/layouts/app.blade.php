<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Attendance Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', system-ui, sans-serif; background: #f5f6fa; }
        .sidebar { width: 260px; background: #146c43 !important; min-height: 100vh; }
        .sidebar .nav-link { color: rgba(255,255,255,.85); border-radius: .5rem; padding: .55rem .9rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: #146c43; font-weight: 600; }
        .sidebar .menu-title { color: rgba(255,255,255,.6); font-size: .78rem; letter-spacing: .03em;
                               text-transform: uppercase; margin: 1rem .9rem .35rem; }
        .sidebar .sub .nav-link { padding-left: 2.2rem; font-size: .95rem; }
        @media (min-width: 768px) { .sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; } }
    </style>
</head>
<body>
@php
    $user = auth()->user();
    $myClasses = $user->allowedClassrooms();
    $active = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
@endphp

{{-- Menu ខាងលើ (សម្រាប់ទូរស័ព្ទ) --}}
<nav class="navbar navbar-dark d-md-none" style="background:#146c43">
    <div class="container-fluid">
        <span class="navbar-brand fw-semibold">📋 Attendance</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="បើក Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="d-flex">
    {{-- Sidebar (Menu ខាងឆ្វេង) --}}
    <aside class="sidebar offcanvas-md offcanvas-start text-white flex-shrink-0" tabindex="-1" id="sidebar">
        <div class="offcanvas-header d-md-none">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="បិទ"></button>
        </div>

        <div class="d-flex flex-column h-100 p-3">
            <a href="{{ route('dashboard') }}" class="text-white text-decoration-none mb-3 d-none d-md-block">
                <div class="fs-5 fw-bold">📋 Attendance</div>
                <div class="small opacity-75">Student Management System</div>
            </a>

            {{-- អ្នកប្រើ --}}
            <div class="bg-white bg-opacity-10 rounded-3 p-2 mb-2">
                <div class="fw-semibold">👤 {{ $user->name }}</div>
                <div class="small opacity-75">
                    {{ $user->isAdmin() ? 'Admin' : 'គ្រូថ្នាក់ '.($myClasses->pluck('name')->join(', ') ?: '—') }}
                </div>
            </div>

            <ul class="nav flex-column gap-1">
                <li><a class="nav-link {{ $active('dashboard') }}" href="{{ route('dashboard') }}">📊 Dashboard</a></li>

                {{-- Manage Attendance --}}
                <li class="menu-title">Manage Attendance</li>
                <li><a class="nav-link {{ $active('attendances.index') }}" href="{{ route('attendances.index') }}">✅ Take Attendance <span class="small opacity-75">(ថ្ងៃនេះ)</span></a></li>
                <li><a class="nav-link {{ $active('attendances.report') }}" href="{{ route('attendances.report') }}">📈 របាយការណ៍ប្រចាំខែ</a></li>

                {{-- View Student + Name Student (10A, 10B) --}}
                <li class="menu-title">Students</li>
                <li><a class="nav-link {{ request()->routeIs('students.*') && ! request('classroom_id') ? 'active' : '' }}" href="{{ route('students.index') }}">👨‍🎓 View Student</a></li>
                <li class="sub">
                    @foreach ($myClasses as $c)
                        <a class="nav-link {{ request()->routeIs('students.index') && request('classroom_id') == $c->id ? 'active' : '' }}"
                           href="{{ route('students.index', ['classroom_id' => $c->id]) }}">• ថ្នាក់ {{ $c->name }}</a>
                    @endforeach
                </li>

                {{-- តែ admin ទេដែលឃើញ --}}
                @if ($user->isAdmin())
                    <li class="menu-title">Admin</li>
                    <li><a class="nav-link {{ $active('classrooms.*') }}" href="{{ route('classrooms.index') }}">🏫 ថ្នាក់</a></li>
                    <li><a class="nav-link {{ $active('teachers.*') }}" href="{{ route('teachers.index') }}">👩‍🏫 គ្រូ</a></li>
                @endif
            </ul>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-3">
                @csrf
                <button class="btn btn-outline-light w-100">🚪 ចាកចេញ</button>
            </form>
        </div>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4" style="min-width: 0">
        {{-- សារជោគជ័យ (បានពី ->with('success', ...)) --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- ខ្លឹមសាររបស់ទំព័រនីមួយៗ --}}
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
