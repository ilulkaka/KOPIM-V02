@extends('adminlte::page')

@section('meta_tags')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ url('/') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendor/adminlte/dist/img/logo.png') }}">
@stop

@section('title')
    @hasSection('title')
        @yield('title')
    @else
        {{ config('adminlte.title', 'KOPIM') }}
    @endif
@stop

@section('content_header')
    @hasSection('content_header_title')
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="m-0">@yield('content_header_title')</h1>
                @hasSection('content_header_subtitle')
                    <p class="kopim-subtitle mb-0">@yield('content_header_subtitle')</p>
                @endif
            </div>
        </div>
    @endif
@stop

@section('content')
    @yield('content_body')
    <div id="spinner-overlay" class="spinner-overlay d-none">
        <div class="dots-loader">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="mt-3 text-light font-weight-semibold">Memproses...</div>
    </div>
@stop

@section('footer')
    <div class="float-right d-none d-sm-inline">
        Version: {{ config('app.version', '3.0.0') }}
    </div>
    <strong>&copy; 2025-{{ date('Y') }} <a href="{{ route('dashboard') }}" style="color:#0f766e;">KOPIM</a>.</strong>
    Koperasi Konsumen Insan Mandiri Jaya.
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/kopim.css') }}">
@stop

@section('js')
    <script src="{{ asset('js/app.js') }}"></script>
@stop
