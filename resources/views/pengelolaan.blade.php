@extends('layouts.app')

@section('title', 'Pengelolaan')

@section('content')
    <h2>Data Pengelolaan Mobil</h2>
    <div class="mobil-list">
        @foreach ($dataMobil as $mobil)
            <div class="card">
                <img src="{{ asset($mobil['gambar']) }}" alt="{{ $mobil['model'] }}" class="mobil-img">
                <h3>{{ $mobil['model'] }}</h3>
                <p>Plat: {{ $mobil['plat'] }}</p>
                <p>Status: {{ $mobil['status'] }}</p>
                <p>Total Biaya: Rp {{ number_format($mobil['total biaya'], 0, ',', '.') }}</p>
                <p>DP: Rp {{ number_format($mobil['dp'], 0, ',', '.') }}</p>
                <p>Sisa Pembayaran: Rp {{ number_format($mobil['sisa pembayaran'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>
@endsection
