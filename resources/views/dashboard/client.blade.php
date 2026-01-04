@extends('layouts.client')

@section('content')

<h1 style="margin-bottom: 24px;">Dashboard Client</h1>

<div style="display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:20px;">

    <div class="card">
        <h3>Total Pesanan</h3>
        <p style="font-size:28px; font-weight:700;">5</p>
    </div>

    <div class="card">
        <h3>Pesanan Aktif</h3>
        <p style="font-size:28px; font-weight:700;">2</p>
    </div>

    <div class="card">
        <h3>Transaksi Selesai</h3>
        <p style="font-size:28px; font-weight:700;">3</p>
    </div>

    <div class="card">
        <h3>Saldo Digunakan</h3>
        <p style="font-size:28px; font-weight:700;">Rp 1.250.000</p>
    </div>

</div>

@endsection
