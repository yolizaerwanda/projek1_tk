<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Retur')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            --primary:#E8D9F0;
            --primary-hover:#D8BFE6;
            --sidebar:#D7C3E3;
            --background:#F9F5FB;
            --border:#E7DCEC;
            --text:#5A4E63;
        }

        body{
            background:var(--background);
            color:var(--text);
            overflow-x:hidden;
        }

        .wrapper{
            display:flex;
            min-height:100vh;
        }

        .content{
            flex:1;
            padding:24px;
            min-width:0;
            transition:margin-left .3s ease;
        }

        /* Overlay saat sidebar mobile terbuka */
        .sidebar-overlay{
            display:none;
            position:fixed;
            inset:0;
            background:rgba(90,78,99,.4);
            z-index:1030;
        }

        .sidebar-overlay.show{
            display:block;
        }

        @media (max-width:991.98px){
            .content{
                padding:16px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    @include('layouts.sidebar')

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="content">

        @include('layouts.navbar')

        @if(session('success'))
            <div class="alert alert-success rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425.02-.022Z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        function openSidebar(){
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        function closeSidebar(){
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        if(toggleBtn){
            toggleBtn.addEventListener('click', function(){
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            });
        }

        overlay.addEventListener('click', closeSidebar);
    });
</script>

</body>
</html>