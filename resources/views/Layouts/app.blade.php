@include('Layouts.header')
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>@yield('title')</title>
</head>
<body>
    @yield('content')
    <script src="{{ asset('js/script.js') }}"></script>
</body>
@include('Layouts.footer')