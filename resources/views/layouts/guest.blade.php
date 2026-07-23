<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    .login-card{

    max-width:500px;
    width:100%;

    padding:35px;

    border-radius:28px;

   background:rgba(255,255,255,.12);

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.35);

    box-shadow:
        0 25px 45px rgba(0,0,0,.18),
        0 10px 20px rgba(31,107,70,.10),
        inset 0 1px 1px rgba(255,255,255,.45);

    transition:.3s ease;

}

.login-card:hover{

    transform:translateY(-4px);

    box-shadow:
        0 35px 60px rgba(0,0,0,.22),
        0 15px 30px rgba(31,107,70,.15);

}
.login-card input{

    width:100%;

    height:52px;

    border-radius:14px;

    border:1px solid rgba(31,107,70,.18);

    background:rgba(255,255,255,.45);

    backdrop-filter:blur(8px);

    transition:.3s;

}

.login-card input:focus{

    background:rgba(255,255,255,.75);

    border-color:#1f6b46;

    box-shadow:0 0 0 .2rem rgba(31,107,70,.15);

    outline:none;

}
    </style>

<body class="font-sans text-gray-900 antialiased"
style="
background-image:url('{{ asset('assets/images/hero-bg.png') }}');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;
min-height:100vh;
">

    <!-- Overlay -->
    <div style="
        position:fixed;
        inset:0;
        background:rgba(255,255,255,.25);
        backdrop-filter:blur(2px);
        z-index:-1;
    "></div>

    <!-- Center Wrapper -->
    <div class="d-flex justify-content-center align-items-center"
         style="min-height:100vh;">

        <!-- Login Card -->
        <div class="w-100"
             style="
                max-width:500px;
                padding:35px;
                border-radius:30px;
                background:rgba(255,255,255,.18);
                backdrop-filter:blur(18px);
                -webkit-backdrop-filter:blur(18px);
                border:1px solid rgba(255,255,255,.35);
                box-shadow:0 20px 50px rgba(0,0,0,.18);
             ">

            {{ $slot }}

        </div>

    </div>

</body>

</html>