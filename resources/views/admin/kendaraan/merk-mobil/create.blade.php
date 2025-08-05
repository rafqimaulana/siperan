@extends('layouts.app')
@section('title', 'Tambah Merk Mobil')
@section('content')
<div class="container p-0 mt-5 shadow border rounded border-light border-1">
    <div class="bg-light border border-2 rounded border-gray mb-2 px-2 py-3">
        <span class="text-primary fw-semibold">Menambahkan Merk Mobil</span>
    </div>
    @include('partials.toast-error')
    <form action="{{ route('admin.kendaraan.merk-mobil.store') }}" method="POST" class="p-4" id="form">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Merk Mobil</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required>
            @error('nama')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex justify-content-between gap-3 mt-4">
            <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
            <div>
                <button type="reset" class="btn btn-danger" id="resetButton">Reset</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
