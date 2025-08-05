@extends('layouts.app')
@section('title', 'Edit Merk Mobil')
@section('content')
<div class="container p-0 mt-5 shadow border rounded border-light border-1">
    <div class="bg-light border border-2 rounded border-gray mb-2 px-2 py-3">
        <span class="text-primary fw-semibold">Edit Merk Mobil</span>
    </div>
    @include('partials.toast-error')
    <form action="{{ route('admin.kendaraan.merk-mobil.update', $merkMobil->id) }}" method="POST" class="p-4">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Merk Mobil</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $merkMobil->nama) }}" required>
            @error('nama')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex justify-content-between gap-3 mt-4">
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus">
                Hapus
            </button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalDelete" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.kendaraan.merk-mobil.destroy', $merkMobil->id) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalDelete">Konfirmasi Hapus</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus merk mobil ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
