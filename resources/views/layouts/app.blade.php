<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="utf-8">
   <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>

   <!-- mobile responsive meta -->
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
   <meta name="description" content="@yield('description', 'Blog artikel seputar teknologi, pemrograman, dan pendidikan.')">
   <meta name="author" content="{{ config('app.name') }}">

   <!-- plugins -->
   <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:600%7cOpen&#43;Sans&amp;display=swap" media="screen">
   <link rel="stylesheet" href="{{ asset('assets/plugins/themify-icons/themify-icons.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/plugins/slick/slick.css') }}">

   <!-- Main Stylesheet -->
   <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

   <!--Favicon-->
   <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
   <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
</head>

<body>
   @include('partials.navbar')

   @if (session('success') || session('error'))
      <div class="container mt-4">
         @include('partials.alerts')
      </div>
   @endif

   @yield('content')

   @include('partials.footer')

   <!-- JS Plugins -->
   <script src="{{ asset('assets/plugins/jQuery/jquery.min.js') }}"></script>
   <script src="{{ asset('assets/plugins/bootstrap/bootstrap.min.js') }}" async></script>
   <script src="{{ asset('assets/plugins/slick/slick.min.js') }}"></script>

   <!-- Main Script -->
   <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

</html>
