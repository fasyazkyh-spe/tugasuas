@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Tambah Jadwal</h3>
    Jumlah dokter: {{ $dokters->count() }}

@foreach($dokters as $dokter)
    <p>{{ $dokter->nama }}</p>
@endforeach

    <form action="{{ route('jadwal.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label>Dokter</label>

           <select name="dokter_id" class="form-control">
    @foreach($dokters as $dokter)
        <option value="{{ $dokter->id }}">
            {{ $dokter->id }} - {{ $dokter->nama }}
        </option>
    @endforeach
</select>

        </div>

        <div class="mb-3">

            <label>Hari</label>

            <select name="hari" class="form-control">

                <option>Senin</option>
                <option>Selasa</option>
                <option>Rabu</option>
                <option>Kamis</option>
                <option>Jumat</option>
                <option>Sabtu</option>

            </select>

        </div>

        <div class="mb-3">

            <label>Jam Mulai</label>

            <input
                type="time"
                name="jam_mulai"
                class="form-control">

        </div>

        <div class="mb-3">

            <label>Jam Selesai</label>

            <input
                type="time"
                name="jam_selesai"
                class="form-control">

        </div>

        <button class="btn btn-success">

            Simpan

        </button>

        <a href="{{ route('jadwal.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection