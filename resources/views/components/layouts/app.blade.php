<div>
    <!DOCTYPE html>

    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Page Title' }}</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="{{ asset('assets/admin-dashboard.css')}}">
        <style>
            .sidebar {
                position: fixed;
                background: rgba(, 0, 0, 0, 0.6);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-right: 1px solid rgba(255, 255, 255, 0.2);
            }

            .sidebar.closed {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 250px;
                transition: margin-left 0.3s ease-in-out;
            }

            .main-content.full-width {
                margin-left: 0;
            }

            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                }

                .sidebar.open {
                    transform: translateX(0);
                }

                .main-content {
                    margin-left: 0;
                }
            }

            .menu-toggle {
                position: absolute;
                top: 10px;
                left: 10px;
                z-index: 101;
            }
        </style>
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                @include('components.layouts.sidebar')


                <!-- Main Content -->
                <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4 main-content">
                    @include('components.layouts.navigasi')


                    {{-- @include('components.layouts.card') --}}
                    {{$slot}}
                </main>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

        <script src="https://unpkg.com/feather-icons"></script>
        <script>
            feather.replace();

            document.querySelector('.menu-toggle').addEventListener('click', function () {
                document.querySelector('.sidebar').classList.toggle('open');
            });
        </script>
    </body>

    </html>
</div>