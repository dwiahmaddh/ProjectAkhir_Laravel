@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="section-sm">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="title-bordered mb-5 d-flex align-items-center">
               <h1 class="h4">Tentang {{ config('app.name') }}</h1>
               <ul class="list-inline social-icons ml-auto mr-3 d-none d-sm-block">
                  <li class="list-inline-item"><a href="#"><i class="ti-facebook"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-twitter-alt"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-linkedin"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-github"></i></a></li>
               </ul>
            </div>
            <img src="{{ asset('assets/images/author-full.jpg') }}" class="img-fluid w-100 mb-4 rounded-lg" alt="about">
            <div class="content">
               <p>{{ config('app.name') }} adalah website blog yang berisi artikel seputar teknologi, pemrograman, pendidikan, dan tips sehari-hari. Website ini dibuat sebagai proyek akhir perkuliahan menggunakan Laravel, PHP, dan MySQL.</p>
               <div class="quote"> <i class="ti-quote-left"></i>
                  <div>
                     <p>Menulis adalah cara terbaik untuk memahami sesuatu, dan berbagi adalah cara terbaik untuk membuatnya bermanfaat.</p>
                  </div>
               </div>
               <hr>
               <h4>Tujuan Website</h4>
               <ul>
                  <li>Menjadi tempat berbagi pengetahuan dan pengalaman belajar.</li>
                  <li>Menyajikan artikel yang mudah dipahami dan terorganisir berdasarkan kategori.</li>
                  <li>Menjadi sarana latihan pengembangan aplikasi web dengan Laravel.</li>
               </ul>
               <h4>Fitur Utama</h4>
               <ul>
                  <li>Artikel terbaru dan artikel populer, lengkap dengan pencarian dan filter kategori.</li>
                  <li>Halaman penulis, komentar pembaca, dan formulir kontak.</li>
                  <li>Panel admin untuk mengelola artikel dan kategori.</li>
               </ul>
               @if ($author)
                  <p>Dikelola oleh <a href="{{ route('author', $author->id) }}">{{ $author->name }}</a>.</p>
               @endif
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
