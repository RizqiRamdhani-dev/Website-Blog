<!DOCTYPE html>
<html lang="id">

<head>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }
    </style>
</head>

<body class="flex bg-gray-100 min-h-screen">

    {{-- SIDEBAR --}}
    @include('admin.sidebar')

    {{-- KONTEN UTAMA --}}
    <div class="w-full">
        @yield('content')
    </div>

</body>

</html>