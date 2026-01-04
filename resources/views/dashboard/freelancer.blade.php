@extends('layouts.freelancer')

@section('content')

<h2 style="margin-bottom:6px">Selamat datang 👋</h2>
<p style="color:#6b7280">Kelola jasa dan pesanan Anda dengan mudah.</p>

<div class="stats" style="margin-top:32px">

    <div class="card stat">
        <h4>Total Jasa</h4>
        <h2>3</h2>
    </div>

    <div class="card stat">
        <h4>Pesanan Masuk</h4>
        <h2>5</h2>
    </div>

    <div class="card stat">
        <h4>Pesanan Selesai</h4>
        <h2>12</h2>
    </div>

    <div class="card stat">
        <h4>Saldo</h4>
        <h2>Rp 1.500.000</h2>
    </div>

</div>

<div class="card" style="margin-top:40px">
    <h3>Jasa Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Desain Logo Profesional</td>
                <td>Desain Grafis</td>
                <td>Rp 500.000</td>
                <td><span class="badge">Aktif</span></td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
