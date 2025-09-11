@extends('layouts.main')

@section('judul', 'Data Penjualan')

@section('konten') 
<div class="container-fluid">
    <h4 class="mb-3">Data Penjualan</h4>
    <nav aria-label="breadcrumb" class="mb-1">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Data Penjualan</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col">
            <div class="mt-3 card">
                <div class="card-header">
                    <div class="d-flex">
                        <div class="pt-1 w-100">
                            <strong>Data Penjualan</strong>
                        </div>
                        <div class="w-100 text-end">
                            <a href="{{ url('/penjualan') }}" class="btn btn-outline-primary btn-sm">
                                Refresh Data <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Flash message --}}
                    @if (Session::has('success'))
                        <div class="alert alert-success" id="flash-message">
                            {{ Session::get('success') }}
                        </div>
                        <script>
                            setTimeout(function (){
                                document.getElementById('flash-message').style.display='none';
                            }, 5000);
                        </script>
                    @endif

                    <div class="mx-3 my-4 row">
                        <div class="col-6">
                            <a href="/penjualan/create" class="btn btn-primary btn-sm">
                                Tambah Data <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                        <div class="col-6">
                            <form action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" placeholder="Cari Data Penjualan ...">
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
                                <th>Tgl Penjualan</th>
                                <th>Nama Barang</th>
                                <th>Jmlh Terjual</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($penjualans->count())
                                @foreach ($penjualans as $penjualan)
                                    <tr>
                                        <td>{{ $penjualan->kode_penjualan }}</td>
                                        <td>{{ $penjualan->tanggal_penjualan->format('d-m-Y') }}</td>
                                        <td>{{ $penjualan->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $penjualan->jumlah_terjual }}</td>
                                        <td>{{ number_format($penjualan->harga_satuan, 0, ',', '.') }}</td>
                                        <td>{{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($penjualan->keterangan == "Lunas")
                                                Status: {{ $penjualan->keterangan }}
                                            @else
                                                Status: Belum Lunas
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('penjualan.edit', $penjualan->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('penjualan.destroy', $penjualan->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data penjualan ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data penjualan</td>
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
