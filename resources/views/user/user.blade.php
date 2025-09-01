@extends ('layouts.main')

@section ('judul', 'Data User')

@section ('konten')
<div class="container-fluid">
    <h4 class="mb-3">Data User</h4>
    <nav aria-label="breadcrumb" class="mb-1">
        <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">Data User</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col">
            <div class="mt-3 card">
                <div class="card-header">
                    <div class="d-flex">
                        <div class="pt-1 w-100">
                            <strong>Data User</strong>
                        </div>
                        <div class="w-100 text-end">
                            <a href="" class="btn btn-outline-primary btn-sm">
                                Refresh Data <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (Session::has('message'))
                        <div class="alert alert-success" id="flash-message">
                            {{Session::get('message')}}
                        </div>
                        <script>
                            setTimeout(function (){
                                document.getElementById('flash-message').style.display='none';
                            }, {{ session('timeout', 5000) }});
                        </script>
                    @endif

                    <div class="mx-3 my-4 row">
                        <div class="col-6 bg-">
                            <a href="/user/create" class="btn btn-primary btn-sm">Tambah Data <i class="fa-solid fa-plus"></i></a>
                        </div>
                        <div class="col-6">
                            <form action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" placeholder="Cari Nama User ...">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td class="text-center">
                                        <a href="{{ route ('user.edit', $user->id)}}" class="btn btn-warning btn-sm"> <i class="bi bi-pencil-square"></i> Edit</a>
                                        <form action="{{ route ('user.destroy', $user->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini?');">
                                            @csrf 
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">
                                            <i class="bi bi-trash3-fill"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection