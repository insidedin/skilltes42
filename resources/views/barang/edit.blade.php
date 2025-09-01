@extends ('layouts.main')

@section ('judul', 'Edit Data Barang')

@section ('konten')
<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <strong>Edit Barang</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" value="{{ $barang->kode_barang }}" required>
                </div>

                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ $barang->nama_barang }}" required>
                </div>

                <div class="mb-3">
                    <label for="jenis_barang" class="form-label">Jenis Barang</label>
                    <input type="text" class="form-control" id="jenis_barang" name="jenis_barang" value="{{ $barang->jenis_barang }}" required>
                </div>

                <div class="mb-3">
                    <label for="suplier" class="form-label">Suplier</label>
                    <input type="text" class="form-control" id="suplier" name="suplier" value="{{ $barang->suplier }}" required>
                </div>

                <div class="mb-3">
                    <label for="stok_awal" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" id="stok_awal" name="stok_awal" value="{{ $barang->stok_awal }}" required>
                </div>

                <div class="mb-3">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="{{ $barang->tanggal_masuk->format('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto Barang</label>
                    @if ($barang->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$barang->foto) }}" alt="Foto Barang" width="100">
                        </div>
                    @endif
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('barang') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
