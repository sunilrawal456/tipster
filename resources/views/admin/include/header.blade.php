<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_assets/css/dataTables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_assets/css/bootstrap-tagsinput.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_assets/css/fullcalendar-scheduler.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="icon" href="{{ asset('assets/img/Layer_1.png') }}" type="image/svg+xml">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tipsmagic</title>
</head>
<style>
    /*Preloader Area CSS*/
    .preloader-area {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #0d6c77;
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader {
        width: 80px;
        aspect-ratio: 1;
        --c: no-repeat linear-gradient(#5f42aa calc(50% - 10px), #ffffff 0 calc(50% + 10px), #5f42aa);
        background: var(--c) 0% 100%, var(--c) 50% 100%, var(--c) 100% 100%;
        background-size: 20% calc(200% + 20px);
        animation: l4 1s infinite linear;
    }

    @keyframes l4 {
        0% {
            background-position: 0% 100%, 50% 100%, 100% 100%;
        }

        100% {
            background-position: 0% 0%, 50% 0%, 100% 0%;
        }
    }
</style>

<body class="sidebar-mini layout-fixed">

    <div class="wrapper">
        <nav class="main-header navbar navbar-expand ">
            <ul class="navbar-nav">
                <li class="nav-item"> <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a> </li>
            </ul>
        </nav>
