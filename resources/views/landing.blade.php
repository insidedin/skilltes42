@extends('layouts.app')

@section('judul', 'YG Select')

@section('konten')
<section class="home py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Text Section -->
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="display-5 fw-bold">
                    Your Favourite <span class="text-primary">Food</span><br>
                    Delivered Fresh<br> and Hot
                </h1>
                <p class="text-muted mt-3">
                    Metus felis imperdiet commodo id. Pellentesque cursus donec viverra morbi semper vulputate sed dictum consectetur. Bibendum elementum morbi malesuada nibh.
                </p>
                <a href="#get-started" class="btn btn-primary btn-lg mt-3 d-inline-flex align-items-center">
                    Get Start
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

                <!-- Social Icons -->
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-primary bg-light rounded-circle p-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-primary bg-light rounded-circle p-3"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-primary bg-light rounded-circle p-3"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Right Image Section -->
            <div class="col-md-6 text-center position-relative">
                <div class="bg-primary rounded-circle d-inline-block p-3 position-relative" style="width: 350px; height: 350px;">
                    <img src="{{ asset('assets/swag.jpeg') }}" alt="Food Image" class="img-fluid rounded-circle" style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 2;">
                    <!-- Optional: add dots or overlays here -->
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">

</section>

<section class="pricing">

</section>
@endsection
