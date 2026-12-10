
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Anak Indonesia Hebat</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Nunito', 'sans-serif']
                    },
                    colors: {
                        primary: {
                            50: '#effcf5',
                            100: '#d6f7e5',
                            500: '#22c477',
                            600: '#16a765',
                            700: '#128653',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Nunito', sans-serif; }

        body { background: #f7faf8; }

        .sidebar {
            width: 260px;
            transition: width .3s ease, transform .3s ease;
        }

        .main-content {
            margin-left: 260px;
            transition: margin-left .3s ease;
        }

        body.sidebar-collapsed .sidebar { width: 82px; }
        body.sidebar-collapsed .main-content { margin-left: 82px; }

        body.sidebar-collapsed .sidebar-text,
        body.sidebar-collapsed .sidebar-heading,
        body.sidebar-collapsed .sidebar-profile-info {
            display: none;
        }

        body.sidebar-collapsed .sidebar-link {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover {
            background: #effcf5;
            color: #128653;
        }

        .sidebar-link.active {
            background: #d6f7e5;
            color: #128653;
            font-weight: 900;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        @media(max-width: 1023px) {
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
                z-index: 70;
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main-content { margin-left: 0 !important; }

            body.sidebar-collapsed .sidebar { width: 260px; }

            body.sidebar-collapsed .sidebar-text,
            body.sidebar-collapsed .sidebar-heading,
            body.sidebar-collapsed .sidebar-profile-info {
                display: block;
            }

            body.sidebar-collapsed .sidebar-link {
                justify-content: flex-start;
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen text-slate-800">

    <!-- Overlay Mobile -->
    <div id="sidebarOverlay"
         class="fixed inset-0 z-[65] hidden bg-slate-900/40 backdrop-blur-sm lg:hidden">
    </div>

    @include('siswa.layouts.partials.sidebar')

    <div class="main-content min-h-screen">

        @include('siswa.layouts.partials.header')

        <main class="px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-[1450px]">
                @yield('content')
            </div>
        </main>

        @include('siswa.layouts.partials.footer')

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const body = document.body;
            const desktopToggle = document.getElementById('desktopSidebarToggle');
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            if (window.innerWidth >= 1024 &&
                localStorage.getItem('healthySidebarCollapsed') === 'true') {
                body.classList.add('sidebar-collapsed');
            }

            desktopToggle?.addEventListener('click', () => {
                body.classList.toggle('sidebar-collapsed');

                localStorage.setItem(
                    'healthySidebarCollapsed',
                    body.classList.contains('sidebar-collapsed')
                );
            });

            mobileToggle?.addEventListener('click', () => {
                body.classList.add('mobile-sidebar-open');
                overlay.classList.remove('hidden');
            });

            function closeSidebar() {
                body.classList.remove('mobile-sidebar-open');
                overlay.classList.add('hidden');
            }

            overlay?.addEventListener('click', closeSidebar);

            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) closeSidebar();
                });
            });

            lucide.createIcons();
        });
    </script>
    


    @stack('scripts')

</body>
</html>
