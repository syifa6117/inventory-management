@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Barang</h5>
    </div>

    <div class="card-body">

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Barang</label>
                <input type="text" class="form-control" value="{{ $barang->id_barang }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori"class="form-control"value="{{ old('kategori', $barang->kategori) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang"class="form-control"value="{{ old('nama_barang', $barang->nama_barang) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga"class="form-control"value="{{ old('harga', $barang->harga) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok"class="form-control"value="{{ old('stok', $barang->stok) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <select name="supplier" class="form-select">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($supplier as $s)
                        <option value="{{ $s->nama }}"
                            {{ old('supplier', $barang->supplier) == $s->nama ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('barang.index') }}" 
                   class="btn btn-secondary">
                   Kembali
                </a>

                <button type="submit" 
                        class="btn btn-warning">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>

@endsection