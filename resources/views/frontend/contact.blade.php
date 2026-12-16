@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="section-sm">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="title-bordered mb-5 d-flex align-items-center">
               <h1 class="h4">Hubungi Kami</h1>
               <ul class="list-inline social-icons ml-auto mr-3 d-none d-sm-block">
                  <li class="list-inline-item"><a href="#"><i class="ti-facebook"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-twitter-alt"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-linkedin"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-github"></i></a></li>
               </ul>
            </div>
         </div>
         <div class="col-md-6">
            <div class="content mb-5">
               <h1>Tanya Apa Saja <br> atau Sekadar Menyapa</h1>
               <p>Punya pertanyaan, saran, atau ingin berkolaborasi? Kirim pesan melalui formulir di samping.</p>
               <h4 class="mt-5">Lebih Suka Email?</h4>
               <p><i class="ti-email mr-2 text-primary"></i><a href="mailto:admin@example.com">admin@example.com</a></p>
               <p><i class="ti-location-pin mr-2 text-primary"></i>Semarang, Jawa Tengah, Indonesia</p>
            </div>
         </div>
         <div class="col-md-6">
            <form method="POST" action="{{ route('contact.send') }}" novalidate>
               @csrf
               <div class="form-group">
                  <label for="name">Nama Anda (Wajib)</label>
                  <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
               </div>
               <div class="form-group">
                  <label for="email">Alamat Email (Wajib)</label>
                  <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                  @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
               </div>
               <div class="form-group">
                  <label for="message">Pesan Anda</label>
                  <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                  @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
               </div>
               <button type="submit" class="btn btn-primary">Kirim Sekarang</button>
            </form>
         </div>
      </div>
   </div>
</section>
@endsection
