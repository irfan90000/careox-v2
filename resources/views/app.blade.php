<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Careox') }}</title>

    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700"
          rel="stylesheet">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/core/menu/menu-types/vertical-menu.css')}}">
    <link defer href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <link defer rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/bootstrap.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/bootstrap-extended.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/colors.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/components.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/vendors/css/extensions/toastr.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/vendors/css/extensions/sweetalert2.min.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/css/pages/app-email.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/vendors/css/vendors.min.css')}}">
    <link defer rel="stylesheet" type="text/css" href="{{asset('frest/vendors/css/calendars/tui-calendar.min.css')}}">


    <!-- Scripts -->
    @routes
{{--    <script src="{{ mix('mix-manifest.js') }}" defer></script>--}}
{{--    <script src="{{ mix('js/vendors.js') }}" defer></script>--}}
    <script src="{{ mix('js/app.js') }}" defer></script>


</head>
<style>
    body * {
        /* color: #222; */
        font-family: "Rubik", Helvetica, Arial, serif;;
        /* font-size: 14px; */
    }
</style>
<body
    class="careox-bg vertical-layout boxicon-layout no-card-shadow 2-columns navbar-sticky footer-static pace-done pace-done email-application calendar-application menu-expanded vertical-menu-modern"
    data-open="click" data-menu="vertical-menu-modern" data-col="2-columns" style="line-height: 1.2">
@inertia

<script>
    var assetBaseUrl = "{{ asset('/') }}";
</script>

<script defer src="{{asset('frest/vendors/js/vendors.min.js')}}"></script>
<script defer src="{{asset('frest/vendors/js/extensions/toastr.min.js')}}"></script>
<script defer src="{{asset('frest/vendors/js/extensions/sweetalert2.all.min.js')}}"></script>
<script defer src="{{asset('frest/vendors/js/extensions/moment.min.js')}}"></script>
<script defer type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>

</body>

</html>
