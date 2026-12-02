@extends('layouts.gudang')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📦 Halaman Gudang</h5>

        <form method="GET" class="d-flex">
            <input type="text" 
                   name="keyword" 
                   value="{{ request('keyword') }}"
                   class="form-control me-2"
                   placeholder="Cari ID / Nama Barang">

            <button class="btn btn-primary">
                Cari
            </button>
        </form>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Supplier</th>
                    <th>Kondisi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td>{{ $b->id_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>Rp {{ number_format($b->harga,0,',','.') }}</td>

                    <td class="text-center">
                        @if($b->stok <= 10)
                            <span class="badge bg-danger">
                                {{ $b->stok }}
                            </span>
                        @else
                            <span class="badge bg-success">
                                {{ $b->stok }}
                            </span>
                        @endif
                    </td>

                    <td>{{ $b->supplier }}</td>

                    <td class="text-center">
                        @if($b->stok <= 10)
                            <span class="badge bg-danger">
                                ⚠ Stok Hampir Habis
                            </span>
                        @else
                            <span class="badge bg-success">
                                ✔ Stok Aman
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection