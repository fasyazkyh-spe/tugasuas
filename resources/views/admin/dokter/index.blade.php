@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow rounded-4 border-0">

        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">👨‍⚕️ Data Dokter</h4>

            <a href="{{ route('dokter.create') }}"
                class="btn btn-light rounded-pill">
                + Tambah Dokter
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
                        <th>Nama</th>
                        <th>Spesialis</th>
                        <th>No HP</th>
                        <th width="170">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($dokters as $dokter)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $dokter->nama }}</td>

                        <td>{{ $dokter->spesialis }}</td>

                        <td>{{ $dokter->no_hp }}</td>

                        <td>

                            <a href="{{ route('dokter.edit',$dokter->id) }}"
                                class="btn btn-warning btn-sm rounded-pill">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('dokter.destroy',$dokter->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm rounded-pill"
                                    onclick="return confirm('Hapus data dokter ini?')">

                                    🗑️ Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada data dokter.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection