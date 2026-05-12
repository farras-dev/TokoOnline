@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Halaman Beranda</h5>
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Selamat Datang, {{ Auth::user()->nama }}</h4>
                    <p>Aplikasi Toko Online dengan hak akses yang anda miliki sebagai
                        <b>@if(Auth::user()->role == 1) Super Admin @else Admin @endif</b>
                        ini adalah halaman utama dari aplikasi Web Programming. Studi Kasus Toko Online.
                    </p>
                    <hr>
                    <p class="mb-0">Kuliah..? BSI Aja !!!</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
