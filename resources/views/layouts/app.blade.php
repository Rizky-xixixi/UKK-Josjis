<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      class="light-style layout-menu-fixed"
      dir="ltr"
      data-theme="theme-default"
      data-assets-path="{{ asset('assets/') }}"
      data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" 
          content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MyInventory')</title>
    <meta name="description" content="@yield('description', '')" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favikon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    
    <!-- IONICONS CDN -->
    <link rel="stylesheet" href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    
    <!--  SELECT2 CSS  -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Page-specific CSS -->
    @stack('styles')
    @yield('styles')

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <!-- JQUERY (PASTIKAN LOAD SEBELUM SELECT2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="layout-menu-fixed layout-navbar-fixed">
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                @include('layouts.navbar')

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                </div>
                <!-- / Content wrapper -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- / Layout page -->
        </div>
        <!-- / Layout container -->

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <style>
    /* PAGINATION MODERN STYLE */
    .pagination-modern {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .pagination-modern .page-item {
        margin: 2px;
    }

    .pagination-modern .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        color: #4b5563;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-size: 0.9rem;
    }

    .pagination-modern .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
    }

    .pagination-modern .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: white;
        box-shadow: 0 8px 15px rgba(102, 126, 234, 0.4);
        font-weight: 600;
    }

    .pagination-modern .page-item.disabled .page-link {
        background: #f9fafb;
        color: #9ca3af;
        border-color: #e5e7eb;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .pagination-modern .page-item.disabled .page-link:hover {
        background: #f9fafb;
        color: #9ca3af;
        border-color: #e5e7eb;
        transform: none;
        box-shadow: none;
    }

    .pagination-modern .page-link i {
        font-size: 0.8rem;
    }

    /* Animation for active page */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .pagination-modern .page-item.active .page-link {
        animation: pulse 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .pagination-modern .page-link {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            font-size: 0.85rem;
        }
    }

    /* TOMBOL AKSI STYLE */
    .action-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px !important;
        padding: 0 !important;
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-group-sm .action-btn {
        width: 30px;
        height: 30px;
    }

    .action-btn i {
        font-size: 1.1rem;
        line-height: 1;
    }

    /* Styling khusus untuk tipe tombol */
    .btn-outline-info.action-btn:hover {
        background-color: var(--bs-info);
        border-color: var(--bs-info);
        color: white;
    }

    .btn-outline-warning.action-btn:hover {
        background-color: var(--bs-warning);
        border-color: var(--bs-warning);
        color: white;
    }

    .btn-outline-danger.action-btn:hover {
        background-color: var(--bs-danger);
        border-color: var(--bs-danger);
        color: white;
    }

    /* Tooltip styling */
    .tooltip {
        font-size: 0.8rem;
    }
    </style>

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    
    <!-- SELECT2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>

    <!-- Custom Scripts -->
    @stack('scripts')
    @yield('scripts')
    
    <!--  SELECT2 INITIALIZATION - FULL FIX  -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tunggu 500ms untuk pastikan semua sudah load
        setTimeout(function() {
            // Cek apakah Select2 sudah tersedia
            if (typeof $.fn.select2 === 'undefined') {
                console.error('Select2 tidak ditemukan!');
                return;
            }
            
            console.log('Menginisialisasi Select2...');
            
            // Inisialisasi semua select dengan class form-select
            $('select.form-select').each(function() {
                var $this = $(this);
                
                // Skip jika sudah diinisialisasi
                if ($this.hasClass('select2-hidden-accessible')) {
                    return;
                }
                
                // Inisialisasi Select2
                $this.select2({
                    theme: 'bootstrap-5',
                    placeholder: $this.data('placeholder') || 'Pilih opsi',
                    allowClear: true,
                    width: '100%'
                });
                
                console.log('Select2 initialized for:', $this.attr('id') || $this.attr('name'));
            });
        }, 500);

        // Inisialisasi Bootstrap Tooltip
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Handler untuk tombol delete
        document.querySelectorAll('.delete-btn, .btn-outline-danger.action-btn').forEach(function(button) {
            button.addEventListener('click', function(e) {
                if (this.classList.contains('delete-btn') || this.classList.contains('btn-outline-danger')) {
                    e.preventDefault();
                    var form = this.closest('form');
                    var itemName = '';
                    
                    // Coba dapatkan nama item dari berbagai elemen
                    var row = this.closest('tr');
                    if (row) {
                        var nameElement = row.querySelector('td:nth-child(2) strong');
                        if (nameElement) {
                            itemName = nameElement.textContent;
                        }
                    }
                    
                    var message = 'Hapus data ini?';
                    if (itemName) {
                        message = 'Hapus "' + itemName + '"?';
                    }
                    
                    if (confirm(message)) {
                        if (form) {
                            form.submit();
                        } else {
                            // Jika bukan form, lakukan aksi langsung
                            e.target.closest('form').submit();
                        }
                    }
                }
            });
        });
    });
    </script>
</body>
</html>