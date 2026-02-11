@extends('layouts.app') 
 
@section('content') 
@include('includes.navbar') 
 
<div class="container"> 
    <div class="row justify-content-center"> 
        <div class="col-6"> 
 
            <div class="card"> 
                <div class="card-header">Tambah Pelanggan</div> 
 
                <div class="card-body"> 
                    <form action="/pelanggan" method="post"> 
                        @csrf 
 
                        <div class="mb-3"> 
                            <label>Nama Pelanggan</label> 
                            <input type="text" 
                                   name="nama_pelanggan" 
                                   class="form-control" 
                                   placeholder="Masukkan nama pelanggan"> 
                        </div> 
 
                        <div class="mb-3"> 
                            <label>Alamat</label> 
                            <input type="text" 
                                   name="alamat" 
                                   class="form-control" 
                                   placeholder="Masukkan alamat"> 
                        </div> 
 
                        <button type="submit" class="btn btn-primary"> 
                            Simpan 
                        </button> 
 
                        <a href="/pelanggan" class="btn btn-secondary"> 
                            Kembali 
                        </a> 
                    </form> 
                </div> 
 
            </div> 
 
        </div> 
    </div> 
</div> 
@endsection