@extends('layouts.app')
@section('title', 'Halaman Aktivitas')
@section('content')
    <h1>Tambah Aktivitas </h1>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="">Nama Aktivitas</label>
                        <input type="text" name="nama_aktivitas" id="nama_aktivitas" class="form-control"
                            value="{{ $aktivitas->nama_aktivitas }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control"
                            value="{{ $aktivitas->deskripsi }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control"
                            value="{{ date('Y-m-d', strtotime($aktivitas->tanggal)) }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control"
                            value="{{ $aktivitas->alamat }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Selesai</label>
                        <input type="checkbox" name="status" id="status" class="form-check-input" value="1"
                            {{ $aktivitas->status == 1 ? 'checked' : '' }}>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
