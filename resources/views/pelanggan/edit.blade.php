@extends('layouts.app') 
 
@section('content') 
@include('includes.navbar') 
 
<div class="container"> 
    <div class="row justify-content-center"> 
        <div class="col-6"> 
 
            <div class="card"> 
                <div class="card-header">Edit Pelanggan</div> 
 
                <div class="card-body"> 
                    <form action="/pelanggan/{{ $pelanggan->no_pelanggan }}" method="post"> 
                        @csrf 
                        @method('PUT') 
 
                        <div class="mb-3"> 
                            <label>Nama Pelanggan</label> 
                            <input type="text" 
                                   name="nama_pelanggan" 
                                   class="form-control" 
 
                                   value="{{ $pelanggan->nama_pelanggan }}"> 
                        </div> 
 
                        <div class="mb-3"> 
                            <label>Alamat</label> 
                            <input type="text" 
                                   name="alamat" 
                                   class="form-control" 
                                   value="{{ old('alamat', $pelanggan->alamat) }}"> 
                        </div> 
 
                        <button type="submit" class="btn btn-primary"> 
                            Update 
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