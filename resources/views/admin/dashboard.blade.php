@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card shadow rounded-4 border-0 text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Dokter</h5>
                    <h2>{{ $dokter }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow rounded-4 border-0 text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Jadwal</h5>
                    <h2>{{ $jadwal }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow rounded-4 border-0 text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Pendaftaran</h5>
                    <h2>{{ $pendaftaran }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow rounded-4 border-0 text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Pasien</h5>
                    <h2>{{ $pasien }}</h2>
                </div>
            </div>
        </div>

        </div>

    <!-- Pendaftaran Terbaru -->

    <div class="card mt-4">

        <div class="card-header">
            <h5>Pendaftaran Terbaru</h5>
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No Antrean</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($pendaftaranTerbaru as $data)

                    <tr>

                        <td>{{ $data->nomor_antrean }}</td>

                        <td>{{ $data->user->name }}</td>

                        <td>{{ $data->jadwal->dokter->nama }}</td>

                        <td>
                            @if($data->status == 'Menunggu')
                                <span class="badge bg-warning">
                                    Menunggu
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Selesai
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada pendaftaran.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection