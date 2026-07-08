@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Selamat Datang, {{ auth()->user()->name }}
    </h2>

    <div class="row">

        <div class="col-md-6">

            <div class="card bg-primary text-white mb-3">

                <div class="card-body">

                    <h5>Total Pendaftaran Saya</h5>

                    <h2>{{ $totalPendaftaran }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card bg-success text-white mb-3">

                <div class="card-body">

                    <h5>Status Terakhir</h5>

                    <h3>
                        {{ $pendaftaranTerakhir->status ?? 'Belum Ada Pendaftaran' }}
                    </h3>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection