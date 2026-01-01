@extends('layouts.app')
@section('title', 'Halaman Data Diri')
@section('content')

    <div class="card">
        <div class="card-header">
            <h1>
                Data Diri
            </h1>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-6" align="left">
                <img src="1.png" alt="foto-diri" width="300px">
                </div>
                <div class="col-6" align="left">
                    <h3>Nama:  {{$nama}}</h3>
                    <h3>NIM: {{$nim}}</h3>
                    <h3>Alamat: {{$alamat}}</h3>
                    <h3>Hobi: {{$hobi}}</h3>
                </div>
            </div>
        </div>
    </div>
@endsection
