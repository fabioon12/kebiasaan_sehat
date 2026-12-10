
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Administrator') | Anak Indonesia Hebat</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .sidebar-transition {
            transition: width .3s ease, transform .3s ease;
        }

        .main-transition {
            transition: margin-left .3s ease;
        }

        .sidebar-collapsed .sidebar-label,
        .sidebar-collapsed .sidebar-section-title,
        .sidebar-collapsed .brand-text,
        .sidebar-collapsed .sidebar-arrow {
            display: none;
        }

        .sidebar-collapsed .sidebar-link {
            justify-content: center;
        }

        .sidebar-collapsed .sidebar-brand {
            justify-content: center;
        }

        .sidebar-collapsed .sidebar-link i {
            margin: 0;
        }

        .nav-active {
            background: linear-gradient(135deg, #059669, #047857);
            color: white !important;
            box-shadow: 0 5px 15px rgba(5, 150, 105, .18);
        }

        .nav-active i {
            color: white !important;
        }

        @media (max-width: 767px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.mobile-open {
                transform: translateX(0);
            }

            #sidebarOverlay.show {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen text-slate-800 antialiased">

    <div id="sidebarOverlay"
         class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm md:hidden">
    </div>

    @include('administrator.layouts.partials.sidebar')

    <div id="mainContent" class="main-transition min-h-screen md:ml-[270px]">

        @include('administrator.layouts.partials.header')

        <main class="min-h-[calc(100vh-140px)] px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        @include('administrator.layouts.partials.footer')

    </div>


    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        const toggleSidebar = document.getElementById('toggleSidebar');
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const closeSidebar = document.getElementById('closeSidebar');

        // DESKTOP COLLAPSE
        toggleSidebar?.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');

            const collapsed = document.body.classList.contains('sidebar-collapsed');

            sidebar.classList.toggle('md:w-[270px]', !collapsed);
            sidebar.classList.toggle('md:w-[85px]', collapsed);

            mainContent.classList.toggle('md:ml-[270px]', !collapsed);
            mainContent.classList.toggle('md:ml-[85px]', collapsed);
        });

        // MOBILE OPEN
        function openMobileSidebar() {
            sidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('show');
        }

        function hideMobileSidebar() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('show');
        }

        mobileSidebarToggle?.addEventListener('click', openMobileSidebar);
        closeSidebar?.addEventListener('click', hideMobileSidebar);
        sidebarOverlay?.addEventListener('click', hideMobileSidebar);

        // DROPDOWN PROFIL
        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton?.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function () {
            profileDropdown?.classList.add('hidden');
        });

        // NOTIFIKASI
        const notificationButton = document.getElementById('notificationButton');
        const notificationDropdown = document.getElementById('notificationDropdown');

        notificationButton?.addEventListener('click', function (e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('hidden');
            profileDropdown?.classList.add('hidden');
        });

        notificationDropdown?.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        document.addEventListener('click', function () {
            notificationDropdown?.classList.add('hidden');
        });

        // ICON
        lucide.createIcons();
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonText: 'Lanjutkan',
                confirmButtonColor: '#059669',
                timer: 3000,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-6 py-2'
                }
            });
        @endif

    });
</script>

    @yield('scripts')
    @stack('scripts')

</body>
</html>
