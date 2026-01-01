@extends('layouts.app')
@section('title', 'Halaman Aktivitas')
@section('content')
    <h1>Tambah Aktivitas </h1>

    <div class="page-content">
       <div class="card">
        <div class="card-body">
            <form action="{{ route('aktivitas.store') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="">Nama Aktivitas</label>
                    <input type="text" name="nama_aktivitas" id="nama_aktivitas" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="">Alamat</label>
                    <input type="text" name="alamat" id="alamat" class="form-control">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
       </div>
    </div>
@endsection
