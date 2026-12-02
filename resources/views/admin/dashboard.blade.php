@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Judul -->
    <div class="mb-4">
        <h4 class="fw-bold">Dashboard Admin</h4>
        <p class="text-muted">Sistem Pergudangan Toko Indonesia</p>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Barang</h6>
                    <h3 class="fw-bold">{{ \App\Models\Barang::count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Supplier</h6>
                    <h3 class="fw-bold">{{ \App\Models\Supplier::count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Stok Hampir Habis</h6>
                    <h3 class="fw-bold text-danger">
                        {{ \App\Models\Barang::where('stok','<=',10)->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h5 class="mb-3">Menu Pengelolaan</h5>

            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('barang.index') }}" class="btn btn-primary">
                    📦 Kelola Barang
                </a>

                <a href="{{ route('supplier.index') }}" class="btn btn-success">
                    🏢 Kelola Supplier
                </a>

                <a href="{{ route('logout') }}" class="btn btn-danger">
                    Logout
                </a>
            </div>

        </div>
    </div>

</div>

@endsection