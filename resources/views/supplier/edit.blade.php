@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit Supplier</h5>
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

        <form action="{{ route('supplier.update',$supplier->id_supplier) }}" method="POST">
        @csrf
        @method('PUT')

            <div class="mb-3">
                <label>ID Supplier</label>
                <input type="text" 
                       class="form-control"
                       value="{{ $supplier->id_supplier }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama"
                       class="form-control"
                       value="{{ $supplier->nama }}">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="alamat"
                       class="form-control"
                       value="{{ $supplier->alamat }}">
            </div>

            <div class="mb-3">
                <label>Kota</label>
                <input type="text" name="kota"
                       class="form-control"
                       value="{{ $supplier->kota }}">
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="telepon"
                       class="form-control"
                       value="{{ $supplier->telepon }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('supplier.index') }}" 
                   class="btn btn-secondary">Kembali</a>

                <button class="btn btn-warning">Update</button>
            </div>

        </form>
    </div>
</div>

@endsection