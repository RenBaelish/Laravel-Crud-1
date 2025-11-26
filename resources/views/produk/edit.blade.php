@extends('layouts.main')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i> Edit Data Produk
        </div>

        <div class="card-body">
            <form action="{{ route('index.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="form-group mb-3">
                    <label for="nama">Nama:</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $produk->nama }}">
                </div>

                <div class="form-group mb-3">
                    <label for="jenis">Jenis:</label>
                    <input type="text" class="form-control" id="jenis" name="jenis" value="{{ $produk->jenis }}">
                </div>

                <div class="form-group mb-3">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi">{{ $produk->deskripsi }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="harga_jual">Harga Jual:</label>
                    <input type="number" class="form-control" id="harga_jual" name="harga_jual" value="{{ $produk->harga_jual }}">
                </div>

                <div class="form-group mb-3">
                    <label for="harga_beli">Harga Beli:</label>
                    <input type="number" class="form-control" id="harga_beli" name="harga_beli" value="{{ $produk->harga_beli }}">
                </div>

                <div class="form-group mb-3">
                    <label for="foto">Foto Produk:</label><br>

                    @if ($produk->foto)
                        <img src="{{ asset('uploads/' . $produk->foto) }}" width="120" class="mb-2">
                    @endif

                    <input type="file" class="form-control" id="foto" name="foto">
                </div>

                <button class="btn btn-primary mt-3">Update Data</button>
            </form>
        </div>
    </div>
</div>
@endsection
