<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    {{-- ONLY GLOBAL LIBRARIES --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <link rel="stylesheet" href="{{ asset('css/datatable.css') }}">
    
     <style>
        /* ✅ REQUIRED LAYOUT STRUCTURE */

        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            background: #f1f5f9;
        }

        /* sidebar assumed fixed width */
        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
        }

        /* main content area */
        .main {
            margin-left: 260px;
            padding: 30px;
            width: calc(100% - 260px);
            min-height: 100vh;
        }
    </style>

</head>

<body>

    {{-- Sidebar --}}
    @include('layouts.student-sidebar')

    {{-- Page Content --}}
    <div class="main">
        @yield('content')
    </div>

    {{-- GLOBAL JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    @yield('scripts')

</body>

</html>