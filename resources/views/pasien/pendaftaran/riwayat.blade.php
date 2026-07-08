@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Riwayat Pendaftaran Saya</h3>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th>No</th>
                <th>Nomor Antrean</th>
                <th>Dokter</th>
                <th>Hari</th>
                <th>Tanggal</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

        @forelse($pendaftarans as $data)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $data->nomor_antrean }}</td>

                <td>{{ $data->jadwal->dokter->nama }}</td>

                <td>{{ $data->jadwal->hari }}</td>

                <td>{{ $data->tanggal_kunjungan }}</td>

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

                <td colspan="6" class="text-center">

                    Belum ada riwayat pendaftaran.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection