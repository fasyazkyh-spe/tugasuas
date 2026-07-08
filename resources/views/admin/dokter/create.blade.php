@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Tambah Dokter</h3>

    <form action="{{ route('dokter.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Dokter</label>
            <input
                type="text"
                name="nama"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Spesialis</label>
            <input
                type="text"
                name="spesialis"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input
                type="text"
                name="no_hp"
                class="form-control">
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('dokter.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection