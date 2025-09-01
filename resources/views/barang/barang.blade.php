@extends ('layouts.main')

@section ('judul', 'Data Barang')

@section ('konten')
<div class="container-fluid">
    <h4 class="mb-3">Data Barang</h4>
    <nav aria-label="breadcrumb" class="mb-1">
        <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">Data Barang</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col">
            <div class="mt-3 card">
                <div class="card-header">
                    <div class="d-flex">
                        <div class="pt-1 w-100">
                            <strong>Data Barang</strong>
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
                            <a href="/barang/create" class="btn btn-primary btn-sm">Tambah Data <i class="fa-solid fa-plus"></i></a>
                        </div>
                        <div class="col-6">
                            <form action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" placeholder="Cari Nama Barang ...">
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
                                <th>Kode</th>
                                <th>Barang</th>
                                <th>Jenis</th>
                                <th>Suplier</th>
                                <th>Stok</th>
                                <th>Tgl Masuk</th>
                                <th>Foto</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if($barangs->count())
                                @foreach ($barangs as $barang)
                                    <tr>
                                        <td>{{ $barang->kode_barang }}</td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>{{ $barang->jenis_barang }}</td>
                                        <td>{{ $barang->suplier }}</td>
                                        <td>{{ $barang->stok_awal }}</td>
                                        <td>{{ $barang->tanggal_masuk->format('d-m-Y') }}</td>
                                        <td>
                                            @if ($barang->foto)
                                                <img src="{{ asset('storage/'.$barang->foto) }}" alt="Foto Barang" width="60">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus barang ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data barang</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection