@extends('layouts.app') 
 
@section('content') 
@include('includes.navbar') 
 
<div class="container"> 
    <div class="row justify-content-center"> 
        <div class="col-6"> 
 
            <div class="card"> 
                <div class="card-header">Tambah Produk</div> 
 
                <div class="card-body"> 
                    <form action="/barang" method="post"> 
                        @csrf 
 
                        <div class="mb-3"> 
                            <label>Nama Barang</label> 
                            <input type="text" name="nama_barang" class="form-control"> 
                        </div> 
 
                        <div class="mb-3"> 
                            <label>Harga</label> 
                            <input type="number" name="harga_barang" class="form-control"> 
                        </div> 
 
                        <button type="submit" class="btn btn-primary">Simpan</button> 
                        <a href="/barang" class="btn btn-secondary">Kembali</a> 
                    </form> 
                </div> 
 
            </div> 
 
 
        </div> 
    </div> 
</div> 
@endsection 