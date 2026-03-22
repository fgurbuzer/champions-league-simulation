<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel='shortcut icon' type='image/x-icon' href='{{ asset('favicon.ico') }}' />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- API Token -->
    <meta name="api_token" content="{{ (Auth::check()) ? Auth::user()->api_token : ''}} ">

    <meta name="jwt_token" content="{{ (Auth::check()) ? Auth::user()->jwt_token : ''}} ">

    {{--    <title>Smart Healthcare Insights</title>--}}
    <title>{{ env('APP_NAME') }}@if(isset($page_title)) | {{$page_title}} @endif</title>




    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.x/css/materialdesignicons.min.css" rel="stylesheet">
    <!--<link rel="stylesheet" href="https://unpkg.com/@icon/themify-icons/themify-icons.css" />-->
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.2.1/ckeditor5.css" />
    <!-- Styles -->

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script>
        window.__asset_url = '{{ asset('') }}';
    </script>



</head>
<body>
    <v-app id="app">


        <v-main>

            <div class="content-wrapper"  id="content-wrapper">
                @yield('content')

            </div>

        </v-main>



    </v-app>
    <script src="https://cdn.ckeditor.com/ckeditor5/44.2.1/ckeditor5.umd.js"></script>
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
