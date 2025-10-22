@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Selamat datang, {{ $username }}!</h2>
    <div class="statistik">
        <div class="card">Total Mobil Masuk: 10</div>
        <div class="card">Total Mobil Keluar: 3</div>
        <div class="card">Transaksi Hari Ini: 5</div>
        <div class="card">Pendapatan: Rp 10.500.000</div>
    </div>
@endsection
