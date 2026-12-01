<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'UMKMHub')</title>

    {{-- Bootstrap 5 --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    {{-- DataTables 1.13.8 --}}
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"
    >

    {{-- CSS Aplikasi --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- CSS khusus halaman --}}
    @stack('styles')
    @yield('styles')
</head>

<body>

    <div class="app-wrapper">

        {{-- Sidebar --}}
        @include('components.sidebar')

        <div class="main-content">

            {{-- Navbar --}}
            @include('components.navbar')

            {{-- Konten halaman --}}
            <main class="page-content">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    {{-- JavaScript Aplikasi --}}
    <script src="{{ asset('js/app.js') }}"></script>

    {{-- JavaScript khusus halaman --}}
    @stack('scripts')
    @yield('scripts')

</body>
</html>
