@extends('layouts.app') 
 
@section('content') 
@include('includes.navbar') 
 
<div class="container"> 
    <div class="row"> 
        <div class="d-flex justify-content-center"> 
            <div class="col-8"> 
 
                @if (session()->has('success')) 
                    <div class="alert alert-success"> 
                        {{ session('success') }} 
                    </div> 
                @endif 
 
                <div class="card"> 
                    <div class="card-header">Data Barang</div> 
 
                    <div class="card-body"> 
 
                        <div class="d-flex justify-content-end mb-3"> 
                            <a class="btn btn-secondary" href="/barang/create">Tambah</a> 
                        </div> 
 
                        <table class="table table-bordered"> 
                            <thead> 
                                <tr> 
                                    <th>Kode Barang</th> 
                                    <th>Nama Barang</th> 
                                    <th>Harga</th> 
                                    <th>Aksi</th> 
                                </tr> 
                            </thead> 
                            <tbody> 
                                @forelse ($barangs as $item) 
                                    <tr> 
                                        <td>{{ $loop->iteration }}</td> 
 
                                        <td>{{ $item->nama_barang }}</td> 
                                        <td>{{ $item->harga_barang }}</td> 
                                        <td> 
                                            <a href="/barang/{{ $item->kode_barang }}/edit" 
                                               class="btn btn-warning btn-sm"> 
                                                Edit 
                                            </a> 
 
                                            <form action="/barang/{{ $item->kode_barang }}" 
                                                  method="post" 
                                                  style="display:inline;"> 
                                                @csrf 
                                                @method('DELETE') 
                                                <button type="submit" 
                                                        class="btn btn-danger 
btn-sm"> 
                                                    Delete 
                                                </button> 
                                            </form> 
                                        </td> 
                                    </tr> 
                                @empty 
                                    <tr> 
                                        <td colspan="5">Tidak ada data 
produk</td> 
                                    </tr> 
                                @endforelse 
                            </tbody> 
                        </table> 
 
                        {{ $barangs->links() }} 
 
                    </div> 
                </div> 
 
            </div> 
        </div> 
    </div> 
</div> 
@endsection