<!DOCTYPE html>
<html lang="id" class="bootstrap-layout">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="{{ asset('adminplus/assets/css/style.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<div class="admin-shell">
<aside class="admin-sidebar" id="adminSidebar">
<a class="admin-brand" href="{{ route('admin.dashboard') }}">AdminPlus <small> / LogBook</small></a>
<div class="admin-user">{{ auth()->user()->name }}</div>
<ul class="sidebar-menu sm-bordered sm-active-button-bg">
@foreach ([['admin.dashboard','admin.dashboard','home','Dashboard'], ['admin.articles.index','admin.articles.*','description','Artikel'], ['admin.categories.index','admin.categories.*','folder','Kategori'], ['admin.messages.index','admin.messages.*','mail_outline','Pesan Masuk']] as [$route,$pattern,$icon,$label])
<li class="sidebar-menu-item {{ request()->routeIs($pattern) ? 'active' : '' }}"><a class="sidebar-menu-button" href="{{ route($route) }}"><i class="sidebar-menu-icon material-icons" aria-hidden="true">{{ $icon }}</i>{{ $label }}</a></li>
@endforeach
</ul>
</aside>
<div class="admin-main">
<header class="admin-topbar"><button type="button" class="btn btn-light admin-toggle" aria-controls="adminSidebar" aria-expanded="false" onclick="var open=document.body.classList.toggle('menu-open');this.setAttribute('aria-expanded',open)">Menu</button><strong>@yield('title', 'Admin')</strong><div class="admin-actions"><a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a><form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-danger btn-sm" type="submit">Logout</button></form></div></header>
<main class="container-fluid p-4">@include('partials.alerts') @yield('content')</main>
</div></div>
<script src="{{ asset('assets/plugins/jQuery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/bootstrap.min.js') }}"></script>
</body></html>
