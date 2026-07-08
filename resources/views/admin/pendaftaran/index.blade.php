@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Data Pendaftaran Pasien</h3>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>No Antrean</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Hari</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

@foreach($pendaftarans as $data)

<tr>

    <td>{{ $data->nomor_antrean }}</td>

    <td>{{ $data->user->name }}</td>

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

    <td>
        <a href="{{ route('admin.pendaftaran.edit', $data->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>
    </td>

</tr>

@endforeach

</tbody>

    </table>

</div>
@endsection