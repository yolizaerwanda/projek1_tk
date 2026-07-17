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
        }
    </style>
</head>
<body>

<div class="wrapper">

    @include('layouts.sidebar')

    <div class="content">

        @include('layouts.navbar')

        @yield('content')

    </div>

</div>

</body>
</html>