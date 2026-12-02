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




@if(app()->getLocale() === 'en')
<div id="google_translate_element" style="display:none;"></div>
<style>
    .goog-te-banner-frame.skiptranslate, .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf { display: none !important; }
    body { top: 0px !important; }
</style>
<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'en',
            autoDisplay: false
        }, 'google_translate_element');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.cookie = "googtrans=/id/en; path=/";
        const triggerEn = setInterval(() => {
            const combo = document.querySelector('.goog-te-combo');
            if (combo) {
                combo.value = 'en';
                combo.dispatchEvent(new Event('change'));
                clearInterval(triggerEn);
            }
        }, 200);
        setTimeout(() => clearInterval(triggerEn), 8000);
    });
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
@else
<script>
    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
</script>
@endif
</body>
</html>
