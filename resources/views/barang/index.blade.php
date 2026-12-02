@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Barang</h5>
        <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
            + Tambah Barang
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Supplier</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td>{{ $b->id_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>Rp {{ number_format($b->harga,0,',','.') }}</td>
                    <td>
                        @if($b->stok <= 10)
                            <span class="badge bg-danger">{{ $b->stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $b->stok }}</span>
                        @endif
                    </td>
                    <td>{{ $b->supplier }}</td>
                    <td class="text-center">
                        <a href="{{ route('barang.edit',$b->id_barang) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('barang.destroy',$b->id_barang) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Data kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    <button class="btn btn-secondary m-3" onclick="window.location.href='{{ route('admin.dashboard') }}'">
        Kembali ke Dashboard
    </button>
</div>

@endsection