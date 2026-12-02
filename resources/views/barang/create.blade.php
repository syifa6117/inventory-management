@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Tambah Barang</h5>
    </div>

    <div class="card-body">

        {{-- TAMPILKAN ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">ID Barang</label>
                <input type="text" name="id_barang"class="form-control"value="{{ old('id_barang') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori"class="form-control"value="{{ old('kategori') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang"class="form-control"value="{{ old('nama_barang') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga"class="form-control"value="{{ old('harga') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok"class="form-control"value="{{ old('stok') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <select name="supplier" class="form-select">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($supplier as $s)
                        <option value="{{ $s->nama }}"
                            {{ old('supplier') == $s->nama ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('barang.index') }}" 
                   class="btn btn-secondary">Kembali</a>

                <button type="submit" 
                        class="btn btn-primary">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection