@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Pendaftaran Berobat</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pendaftaran.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Pilih Jadwal</label>

            <select name="jadwal_id" class="form-control">

                @foreach($jadwals as $jadwal)

                    <option value="{{ $jadwal->id }}">
                        Dr. {{ $jadwal->dokter->nama }}
                        -
                        {{ $jadwal->hari }}
                        ({{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }})
                    </option>

                @endforeach

            </select>

        </div>

        <button class="btn btn-primary">
            Daftar
        </button>

    </form>

</div>

@endsection