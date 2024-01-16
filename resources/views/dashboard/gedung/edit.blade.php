@extends('layout.main')
@section('title', 'Edit gedung')
@section('content')
    <div class="container mt-3">
        <form class="bg-white p-4" style="border-radius: 20px;" method="POST" action="/gedung/{{ $gedung->id_gedung }}">
            @method('PUT')
            @csrf
       
                <input type="hidden" class="form-control" id="id_customer" name="id_gedung" required
                    value="{{ $gedung->id_gedung
                     }}"readonly>
       
            <div class="mb-2">
                <label for="nama" class="form-label">Nama Gedung</label>
                <input type="text" class="form-control" id="nama_gedung" name="nama_gedung" required
                    value="{{ $gedung->nama_gedung }}">
            </div>
            <div class="mb-2">
                <label for="nama" class="form-label">Lattitude</label>
                <input type="text" class="form-control" id="lattitude" name="lattitude" required
                    value="{{ $gedung->lattitude }}">
            </div>
            <div class="mb-2">
                <label for="nama" class="form-label">Longtitude</label>
                <input type="text" class="form-control" id="longtitude" name="longtitude" required
                    value="{{ $gedung->longtitude }}">
            </div>
            <button type="submit" class="btn text-white" style="background: #51AADD">Ubah</button>
            <a href="/kantin" class="btn btn-light px-3">Kembali</a>
        </form>
    </div>
@endsection
