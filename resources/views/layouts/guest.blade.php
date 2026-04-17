<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'MovieShelf') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <style>
            body {
                background-color: #121212 !important;
                color: #ffffff !important;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                background-color: #2c2c2c !important;
                border: 1px solid #444 !important;
                border-radius: 1rem !important;
            }
            .form-control {
                background-color: #1a1a1a !important;
                border-color: #0dcaf0 !important;
                color: #ffffff !important;
            }
            .form-control:focus {
                background-color: #1a1a1a !important;
                border-color: #0dcaf0 !important;
                color: #ffffff !important;
                box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25) !important;
            }
            .form-label {
                color: #0dcaf0 !important;
            }
            .btn-info {
                background-color: #0dcaf0 !important;
                border-color: #0dcaf0 !important;
                color: #000 !important;
            }
            .btn-info:hover {
                background-color: #0bb5d8 !important;
                border-color: #0bb5d8 !important;
            }
            .text-info {
                color: #0dcaf0 !important;
            }
            a {
                color: #0dcaf0 !important;
            }
            a:hover {
                color: #0bb5d8 !important;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-5">
                    <div class="text-center mb-5">
                        <h1 class="fw-bold text-info">MovieShelf</h1>
                        <p class="text-secondary">Your movie library</p>
                    </div>
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
