@extends('layout.main')
@section('title', 'Edit versi')
@section('content')
    <div class="container mt-3">
        <form class="bg-white p-4" style="border-radius: 20px;" method="POST" action="/mobileapp/{{ $version->id }}">
            @method('PUT')
            @csrf

                <input type="hidden" class="form-control" id="id" name="id" required
                    value="{{ $version->id
                     }}"readonly>

            <div class="mb-2">
                <label for="nama" class="form-label">Version Number</label>
                <input type="text" class="form-control" id="version_number" name="version_number" required
                    value="{{ $version->version_number }}">
            </div>
            <div class="mb-2">
                <label for="nama" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keterangan" name="keterangan" required
                    value="{{ $version->keterangan }}">
            </div>
            <button type="submit" class="btn text-white" style="background: #51AADD">Ubah</button>
            <a href="/kantin" class="btn btn-light px-3">Kembali</a>
        </form>
    </div>
@endsection
