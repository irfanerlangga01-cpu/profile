@extends('layouts.app')
@section('title', 'Halaman Kontak')
@section('content')
    <h1>My Personal Website</h1>

    <div class="page-content">
        <h3>Kontak</h3>
        <p>Email: {{ $email }}</p>
        <p>No HP: {{ $no_hp }}</p>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('kontak.kirim') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Email</label>
                        <input type="text" name="email" id="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Nomor HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Pesan</label>
                        <input type="text" name="pesan" id="pesan" class="form-control">
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
