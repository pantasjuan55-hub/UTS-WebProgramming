@extends('layouts.app')

@section('title', 'Menu Makanan Parikoro')

@section('content')
<h3 class="mb-4 text-center">Menu Makanan Parikoro</h3>

<div class="row">
@foreach ($menu as $index => $item)
    <div class="col-md-4 mb-4">
        <div class="card menu-card text-white
            @if($index % 3 == 0) bg-primary
            @elseif($index % 3 == 1) bg-success
            @else bg-warning text-dark
            @endif">
            <div class="card-body">
                <h5 class="card-title">{{ $item['nama'] }}</h5>
                <p class="card-text">
                    Harga: <strong>Rp {{ number_format($item['harga']) }}</strong>
                </p>
                <button class="btn btn-light btn-sm">Pesan</button>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
