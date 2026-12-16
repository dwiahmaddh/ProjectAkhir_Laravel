<footer class="section-sm pb-0 border-top border-default">
   <div class="container">
      <div class="row justify-content-between">
         <div class="col-md-4 mb-4">
            <a class="mb-4 d-block" href="{{ route('home') }}">
               <img class="img-fluid" width="150px" src="{{ asset('assets/images/logo.png') }}" alt="LogBook">
            </a>
            <p>Blog artikel seputar teknologi, pemrograman, dan pendidikan yang ditulis dengan bahasa sederhana.</p>
         </div>

         <div class="col-lg-2 col-md-4 col-6 mb-4">
            <h6 class="mb-4">Menu</h6>
            <ul class="list-unstyled footer-list">
               <li><a href="{{ route('home') }}">Home</a></li>
               <li><a href="{{ route('about') }}">About</a></li>
               <li><a href="{{ route('contact') }}">Contact</a></li>
               <li><a href="{{ route('login') }}">Admin</a></li>
            </ul>
         </div>

         <div class="col-lg-2 col-md-4 col-6 mb-4">
            <h6 class="mb-4">Social Links</h6>
            <ul class="list-unstyled footer-list">
               <li><a href="#">facebook</a></li>
               <li><a href="#">twitter</a></li>
               <li><a href="#">linkedin</a></li>
               <li><a href="#">github</a></li>
            </ul>
         </div>
      </div>
      <div class="scroll-top">
         <a href="javascript:void(0);" id="scrollTop"><i class="ti-angle-up"></i></a>
      </div>
      <div class="text-center">
         <p class="content">&copy; {{ date('Y') }} {{ config('app.name') }}. Template oleh <a href="https://themefisher.com/" target="_blank" rel="noopener">Themefisher</a></p>
      </div>
   </div>
</footer>
