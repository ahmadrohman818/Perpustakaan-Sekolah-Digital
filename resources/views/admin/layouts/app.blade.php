<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LIBRARY | {{ $title ?? 'Dashboard' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('template-admin/src/assets/css/styles.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    @yield('css')

    <!-- Custom Style -->
    <style>
        :root {
            --primary-color: #5d87ff;
            --bg-soft: #f4f7fe;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-soft);
            color: #2a3547;
            letter-spacing: -0.01em;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Card */
        .card {
            border-radius: 16px;
            border: 1px solid rgba(225, 230, 239, 0.7);
            box-shadow: 0 10px 25px rgba(145, 158, 171, 0.1);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 15px 35px rgba(145, 158, 171, 0.15);
        }

        /* Table */
        .table thead th {
            background-color: #f9faff;
            color: #5a6a85;
            font-weight: 700;
            border-bottom: 2px solid #ebf1f6;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 15px;
        }

        /* Button */
        .btn {
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            box-shadow: 0 4px 12px rgba(93, 135, 255, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(93, 135, 255, 0.35);
        }

        /* Layout */
        .container-fluid {
            padding: 25px;
            max-width: 1600px;
        }

        /* Print */
        @media print {

            .left-sidebar,
            .app-header,
            #preloader,
            .no-print {
                display: none !important;
            }

            .page-wrapper,
            .body-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                display: block !important;
                position: relative !important;
            }

            .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }

            body {
                background: white !important;
            }
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader" style="position: fixed; inset: 0; display: flex; justify-content: center; align-items: center;">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status"
                style="width: 3.5rem; height: 3.5rem; border-width: 0.25em;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 fw-bold text-dark" style="letter-spacing: 2px;">LIBRARY</p>
        </div>
    </div>

    <!-- Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        @include('admin.layouts.sidebar')

        <div class="body-wrapper">
            @include('admin.layouts.header')

            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('template-admin/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/js/app.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/libs/simplebar/dist/simplebar.js') }}"></script>

    <!-- Plugin JS -->
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    @yield('js')

    <script>
        // Preloader
        $(window).on('load', function() {
            $('#preloader').delay(350).fadeOut('slow');
        });

        // SweetAlert
        @if (session('status'))
            swal({
                title: '{{ session('title') ?? (session('status') == 'success' ? 'Success!' : 'Oops!') }}',
                text: '{{ session('message') }}',
                icon: '{{ session('status') }}',
                buttons: {
                    confirm: {
                        text: "Understood",
                        className: "btn btn-primary",
                        closeModal: true
                    }
                }
            });
        @endif
    </script>
</body>

</html>
