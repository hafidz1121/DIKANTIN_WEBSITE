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
                        <th>Version Number</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mobileVersion as $m)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $m->version_number }}</td>
                            <td>{{ $m->keterangan }}</td>


                            <td>

                                <div class="d-flex align-items-center gap-1" style="color: white;">
                                    <a href="/mobileapp/{{ $m->id }}/edit" class="btn btn-warning btn-sm"
                                        style="color: white;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit</a>|
                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $m->id }}">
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
                    <h5 class="modal-title" id="tambahdataLabel"> Tambah Versi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ Route('mobileapp.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Version Number</label>
                            <input type="text" class="form-control" name="version_number">
                        </div>
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Keterangan</label>
                            <input type="text" class="form-control" name="keterangan">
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
                    fetch('/mobileapp/' + itemId, {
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
