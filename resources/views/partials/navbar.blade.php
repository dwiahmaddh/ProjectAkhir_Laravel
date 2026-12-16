<!-- navigation -->
<header class="sticky-top bg-white border-bottom border-default">
   <div class="container">

      <nav class="navbar navbar-expand-lg navbar-white">
         <a class="navbar-brand" href="{{ route('home') }}">
            <img class="img-fluid" width="150px" src="{{ asset('assets/images/logo.png') }}" alt="LogBook">
         </a>
         <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navigation">
            <i class="ti-menu"></i>
         </button>

         <div class="collapse navbar-collapse text-center" id="navigation">
            <ul class="navbar-nav ml-auto">
               <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('home') }}">Home</a>
               </li>
               <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('about') }}">About</a>
               </li>
               @if (isset($navAuthor) && $navAuthor)
                  <li class="nav-item {{ request()->routeIs('author') ? 'active' : '' }}">
                     <a class="nav-link" href="{{ route('author', $navAuthor->id) }}">Author</a>
                  </li>
               @endif
               <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('contact') }}">Contact</a>
               </li>
            </ul>

            <!-- search -->
            <div class="search px-4">
               <button id="searchOpen" class="search-btn"><i class="ti-search"></i></button>
               <div class="search-wrapper">
                  <form action="{{ route('home') }}" method="GET" class="h-100">
                     <input class="search-box pl-4" id="search-query" name="s" type="search" placeholder="Ketik &amp; tekan Enter..." value="{{ request('s') }}">
                  </form>
                  <button id="searchClose" class="search-close"><i class="ti-close text-dark"></i></button>
               </div>
            </div>

         </div>
      </nav>
   </div>
</header>
<!-- /navigation -->
