@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Edit Jadwal</h3>

    <form action="{{ route('jadwal.update',$jadwal->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Dokter</label>

            <select name="dokter_id" class="form-control">

                @foreach($dokters as $dokter)

                    <option
                        value="{{ $dokter->id }}"
                        {{ $jadwal->dokter_id == $dokter->id ? 'selected' : '' }}>

                        {{ $dokter->nama }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label>Hari</label>

            <select name="hari" class="form-control">

                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)

                    <option
                        value="{{ $hari }}"
                        {{ $jadwal->hari == $hari ? 'selected' : '' }}>

                        {{ $hari }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label>Jam Mulai</label>

            <input
                type="time"
                name="jam_mulai"
                class="form-control"
                value="{{ $jadwal->jam_mulai }}">

        </div>

        <div class="mb-3">

            <label>Jam Selesai</label>

            <input
                type="time"
                name="jam_selesai"
                class="form-control"
                value="{{ $jadwal->jam_selesai }}">

        </div>

        <button class="btn btn-success">

            Update

        </button>

        <a href="{{ route('jadwal.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection