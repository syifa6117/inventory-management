@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Tambah Supplier</h5>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('supplier.store') }}" method="POST">
        @csrf

            <div class="mb-3">
                <label>ID Supplier</label>
                <input type="text" name="id_supplier" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control">
            </div>

            <div class="mb-3">
                <label>Kota</label>
                <input type="text" name="kota" class="form-control">
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('supplier.index') }}" 
                   class="btn btn-secondary">Kembali</a>

                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

@endsection