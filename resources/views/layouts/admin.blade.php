<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        <div class="bg-dark text-white p-3 d-flex flex-column" style="width:250px; height:100vh;">
            <h4 class="mb-4">Admin Panel</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link text-white">👤 Users</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teachers.index') }}" class="nav-link text-white">📚 Teachers</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('classes.index') }}" class="nav-link text-white">🏫 Classes</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.absences.index') }}" class="nav-link text-white">📝 Absences</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.substitutions.index') }}" class="nav-link text-white">🔄 Substitutions</a>
                </li>
            </ul>

            {{-- Spacer biar logout selalu di bawah --}}
            <div class="mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-danger w-100">Logout</button>
                </form>
            </div>
        </div>

        {{-- Main content --}}
        <div class="p-4 flex-grow-1">
            @yield('content')
        </div>
    </div>
</body>

</html>
