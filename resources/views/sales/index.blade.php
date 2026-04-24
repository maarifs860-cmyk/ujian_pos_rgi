@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Penjualan</h1>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">Tambah Penjualan</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Suplier</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $sale->supplier->name ?? 'Tidak tersedia' }}</td>
                <td>{{ $sale->total }}</td>
                <td>
                    <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-warning">Ubah</a>
                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
