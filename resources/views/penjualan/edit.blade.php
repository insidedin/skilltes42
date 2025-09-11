@extends('layouts.main')

@section('judul', 'Edit Penjualan')

@section('konten')
<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <strong>Edit Penjualan</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Kode Penjualan --}}
                <div class="mb-3">
                    <label for="kode_penjualan" class="form-label">Kode Penjualan</label>
                    <input type="text" 
                           class="form-control @error('kode_penjualan') is-invalid @enderror" 
                           id="kode_penjualan" 
                           name="kode_penjualan" 
                           value="{{ old('kode_penjualan', $penjualan->kode_penjualan) }}" 
                           required>
                    @error('kode_penjualan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Penjualan --}}
                <div class="mb-3">
                    <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan</label>
                    <input type="date" 
                           class="form-control @error('tanggal_penjualan') is-invalid @enderror" 
                           id="tanggal_penjualan" 
                           name="tanggal_penjualan" 
                           value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan->format('Y-m-d')) }}" 
                           required>
                    @error('tanggal_penjualan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Barang (dropdown lebih aman) --}}
                <div class="mb-3">
                    <label for="barang_id" class="form-label">Nama Barang</label>
                    <select name="barang_id" id="barang_id" 
                            class="form-select @error('barang_id') is-invalid @enderror" 
                            required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" 
                                {{ old('barang_id', $penjualan->barang_id) == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah Terjual --}}
                <div class="mb-3">
                    <label for="jumlah_terjual" class="form-label">Jumlah Terjual</label>
                    <input type="number" 
                           class="form-control @error('jumlah_terjual') is-invalid @enderror" 
                           id="jumlah_terjual" 
                           name="jumlah_terjual" 
                           value="{{ old('jumlah_terjual', $penjualan->jumlah_terjual) }}" 
                           required>
                    @error('jumlah_terjual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga Satuan --}}
                <div class="mb-3">
                    <label for="harga_satuan" class="form-label">Harga Satuan</label>
                    <input type="number" 
                           class="form-control @error('harga_satuan') is-invalid @enderror" 
                           id="harga_satuan" 
                           name="harga_satuan" 
                           value="{{ old('harga_satuan', $penjualan->harga_satuan) }}" 
                           required>
                    @error('harga_satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <input type="text" 
                           class="form-control @error('keterangan') is-invalid @enderror" 
                           id="keterangan" 
                           name="keterangan" 
                           value="{{ old('keterangan', $penjualan->keterangan) }}" 
                           placeholder="Masukkan keterangan">
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('penjualan') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
