<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MovieShelf') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Boxicons -->
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #121212 !important;
            color: #ffffff !important;
        }
        .card {
            background-color: #2c2c2c !important;
            border: none !important;
            border-radius: 1rem !important;
        }
        .navbar {
            background-color: #2c2c2c !important;
            border-bottom: 1px solid #444 !important;
        }
        .btn-outline-info {
            color: #0dcaf0 !important;
            border-color: #0dcaf0 !important;
        }
        .btn-outline-info:hover {
            background-color: #0dcaf0 !important;
            color: #000 !important;
        }
        .text-info {
            color: #0dcaf0 !important;
        }
        .border-info {
            border-color: #0dcaf0 !important;
        }
    </style>
</head>
<body class="bg-dark text-light">
    @include('layouts.navigation')

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Custom JS -->
    <script>
        // Add any custom JavaScript here
    </script>
</body>
</html>
