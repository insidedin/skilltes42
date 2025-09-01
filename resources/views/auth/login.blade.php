@extends('layouts.auth')

@section('judul', 'Halaman Login')

@section('konten')
    <div class="login-card">
        <div class="row">
            <!-- bagian kiri -->
             <div class="col-md-6">
                <img src="{{ asset('assets/bm.jpg')}}" alt="" class="img-fluid">
             </div>

             <!-- bagian kanan -->
            <div class="col-md-6">
                <div class="card-body">
                    <h4 class="text-center mt-4">Admin Login</h4>
                    <form action="" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                    </form>

                    <!-- navigasi halaman home -->
                     <div class="text-center mt-3">
                        <a href="/"> Kembali ke Home</a>
                     </div>
                </div>
            </div>
        </div>
    </div>
@endsection