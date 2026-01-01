@extends('layouts.app')
@section('title', 'Halaman Beranda')
@section('content')
    <h1>My Personal Website</h1>

    <div class="page-content">
        <h2>{{$salam}}</h2>
        <p>{{$penjelasan}}</p>
    </div>
@endsection
