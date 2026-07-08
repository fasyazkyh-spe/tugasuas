@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Edit Dokter</h3>

    <form action="{{ route('dokter.update', $dokter->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Dokter</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="{{ $dokter->nama }}">
        </div>

        <div class="mb-3">
            <label>Spesialis</label>
            <input
                type="text"
                name="spesialis"
                class="form-control"
                value="{{ $dokter->spesialis }}">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input
                type="text"
                name="no_hp"
                class="form-control"
                value="{{ $dokter->no_hp }}">
        </div>

        <button class="btn btn-success">Update</button>

        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection