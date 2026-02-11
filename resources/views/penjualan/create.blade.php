@extends('layouts.app')

@section('content')
    @include('includes.navbar')
    <div class="container">
        <div class="card mt-4">
            <div class="card-header">
                <h3>Tambah Penjualan</h3>
            </div>
            <div class="card-body">
                <form action="/penjualan " method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="no_pelanggan">Pelanggan</label>
                        <select class="form-select" name="no_pelanggan" id="no_pelanggan" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggans as $pelanggan)
                                                        <option value="{{ $pelanggan->no_pelanggan }}">{{ 
                                $pelanggan->nama_pelanggan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="kode_barang">Produk</label>
                        <select class="form-select" name="kode_barang" id="kode_barang" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($barangs as $barang)
                                                <option value="{{ $barang->kode_barang }}">{{ $barang->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                  

                    <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection