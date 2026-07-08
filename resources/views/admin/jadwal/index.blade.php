@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow rounded-4 border-0">

        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">📅 Data Jadwal Dokter</h4>

            <a href="{{ route('jadwal.create') }}" class="btn btn-light rounded-pill">
                + Tambah Jadwal
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-hover table-striped align-middle">

    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Dokter</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th width="170">Aksi</th>
        </tr>
    </thead>

        <tbody>

        @forelse($jadwals as $jadwal)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $jadwal->dokter->nama }}</td>

                <td>{{ $jadwal->hari }}</td>

                <td>{{ $jadwal->jam_mulai }}</td>

                <td>{{ $jadwal->jam_selesai }}</td>

                <td>

                    <a href="{{ route('jadwal.edit',$jadwal->id) }}"
                       class="btn btn-warning btn-sm rounded-pill me-1">
                        ✏️ Edit
                    </a>
                    <form
                        action="{{ route('jadwal.destroy',$jadwal->id) }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-danger btn-sm rounded-pill"
                            onclick="return confirm('Yakin hapus?')">
                            🗑️ Hapus
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" class="text-center">

                    Belum ada jadwal

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

        </div>
    </div>
</div>

@endsection