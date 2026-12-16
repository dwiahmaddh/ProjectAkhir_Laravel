<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="utf-8">
   <title>Login Admin - {{ config('app.name') }}</title>
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="{{ asset('adminplus/assets/css/style.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:600%7cOpen&#43;Sans&amp;display=swap">
   <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
   <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
</head>

<body class="admin">
   <div class="container">
      <div class="row justify-content-center align-items-center" style="min-height:100vh">
         <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
               <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" width="150" alt="LogBook"></a>
            </div>
            <div class="card">
               <div class="card-body p-4">
                  <h1 class="h5 mb-4 text-center">Login Admin</h1>
                  <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                     @csrf
                     <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                     </div>
                     <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                     </div>
                     <div class="form-group form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input" value="1">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                     </div>
                     <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                  </form>
               </div>
            </div>
            <p class="text-center mt-3"><a href="{{ route('home') }}">&larr; Kembali ke website</a></p>
         </div>
      </div>
   </div>
</body>

</html>
