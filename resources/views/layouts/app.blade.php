<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
</head>
<body>

    <header>
        <h1>Library System</h1>
        <hr>
        
<nav>
    <a href="/">Home</a> |
    <a href="/books">Books</a> |
    <a href="/categories">Categories</a> |
    <a href="/members">Members</a>
    <a href="{{ route('borrowings.index') }}">Peminjaman</a>

    @can('manage-users')
    <a class="nav-link" href="{{ route('users.index') }}">
        Kelola Pengguna
    </a>
    @endcan

</nav>
<hr>

    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Library System</p>
    </footer>

</body>
</html>
