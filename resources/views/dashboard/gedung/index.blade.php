@extends('layout.main')
@section('title', $title)
@section('content')
    <div class="container-fluid mt-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahdata">
            <i class="bx bxs-user-plus"></i>tambah data
        </button>
        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76% !important;">
            <table class="table table-striped table-hover w-100 nowrap" width="100%" id="table-menu"
                style="height: 10% !important">
                <thead>
                    <tr>
                        @php
                            $no = 1;
                        @endphp
                        <th>No</th>
                        <th>Nama Gedung</th>
                        <th>Latitude</th>
                        <th>Longtitude</th>
                  
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gedung as $m)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $m->nama_gedung }}</td>
                            <td>{{ $m->lattitude }}</td>
                            <td>{{ $m->longtitude }}</td>
             
                         
                            <td>
                    
                                <div class="d-flex align-items-center gap-1" style="color: white;">
                                    <a href="/gedung/{{ $m->id_gedung }}/edit" class="btn btn-warning btn-sm"
                                        style="color: white;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit</a>|
                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $m->id_gedung }}">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                                
                                </div>
                            </td>
                        </tr>
                    @endforeach
                 
                </tbody>
            </table>

        </div>
    </div>


    <div class="modal fade" id="tambahdata" tabindex="-1" aria-labelledby="tambahdataLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahdataLabel"> Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tambah_gedung" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Nama Gedung</label>
                            <input type="text" class="form-control" name="nama_gedung">
                        </div>
                        <div class="form-group mb-3">
                            <label class=" col-form-label">latitude</label>
                            <input type="text" class="form-control" name="lattitude">
                        </div>
                        <div class="form-group mb-3 mb">
                            <label class=" col-form-label">Longtitude</label>
                            <input type="text" class="form-control" name="longtitude">
                        </div>
                   
                    
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Simpan</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

 
    <script>



        document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-btn')) {
            const itemId = e.target.getAttribute('data-id');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: 'Apa kamu yakin ingin menghapus item ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim permintaan penghapusan ke endpoint yang sesuai di controller
                    fetch('/hapusgedung/' + itemId, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                        
                            Swal.fire(
                            'Terhapus!',
                            'Item berhasil dihapus.',
                            'success'
                        ).then(() => {
                            window.location.reload();
                        });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                }
            });
        }
    });
    </script>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#table-menu').DataTable();
        });
    </script>
@endpush
