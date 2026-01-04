@extends('layouts.app')

@section('content')
<div class="container" style="max-width:400px;padding:4rem 0">
    <h2>Lupa Password</h2>
    <p>Masukkan email untuk reset password</p>

    <form>
        <input type="email" placeholder="Email" required>
        <button class="btn btn-primary" style="width:100%;margin-top:1rem">
            Kirim Link Reset
        </button>
    </form>
</div>
@endsection
