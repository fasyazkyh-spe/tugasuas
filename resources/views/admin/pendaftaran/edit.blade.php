@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Edit Status Pendaftaran</h3>

    <form action="{{ route('admin.pendaftaran.update', $pendaftaran->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">

                <option value="Menunggu"
                    {{ $pendaftaran->status == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Selesai"
                    {{ $pendaftaran->status == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

            </select>
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('admin.pendaftaran.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection