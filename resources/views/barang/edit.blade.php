@extends('layouts.app') 
 
@section('content') 
    @include('includes.navbar') 
 
    <div class="container"> 
        <div class="row justify-content-center"> 
            <div class="col-6"> 
 
                <div class="card"> 
                    <div class="card-header">Edit Barang</div> 
 
                    <div class="card-body"> 
                        <form action="/barang/{{ $barang->kode_barang }}" method="post"> 
                            @csrf 
                            @method('PUT') 
 
                            <div class="mb-3"> 
                                <label>Nama Barang</label> 
                                <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}"> 
                            </div> 
 
                            <div class="mb-3"> 
                                <label>Harga</label> 
                                <input type="number" name="harga_barang" class="form-control" 
                                    value="{{ old('harga_barang', $barang->harga_barang) }}"> 
                            </div> 

                            <button type="submit" class="btn btn-primary">Update</button> 
                            <a href="/produk" class="btn btn-secondary">Kembali</a> 
                        </form> 
 
                    </div> 
 
                </div> 
 
            </div> 
        </div> 
    </div> 
@endsection 