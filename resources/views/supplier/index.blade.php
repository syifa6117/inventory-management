@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Supplier</h5>
        <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm">
            + Tambah Supplier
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
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Telepon</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($supplier as $s)
                <tr>
                    <td>{{ $s->id_supplier }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>{{ $s->kota }}</td>
                    <td>{{ $s->telepon }}</td>
                    <td class="text-center">
                        <a href="{{ route('supplier.edit',$s->id_supplier) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('supplier.destroy',$s->id_supplier) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Data kosong</td>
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