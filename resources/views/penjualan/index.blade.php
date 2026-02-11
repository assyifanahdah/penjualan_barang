@extends('layouts.app')

@section('content')
@include('includes.navbar')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">Data Penjualan</div>

                <div class="card-body">

                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-secondary" href="/penjualan/create">Tambah</a>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualans as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    
                                    <td>
                                        {{ $item->pelanggan->nama_pelanggan ?? '-' }}
                                    </td>

                        
                                    <td>
                                        {{ $item->barang->nama_barang ?? '-' }}
                                    </td>

                                    <td>{{ $item->tanggal_penjualan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Data belum ada
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $penjualans->links() }}

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
