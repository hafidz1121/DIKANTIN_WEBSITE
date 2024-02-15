@extends('layout.main')
@section('title', 'Jadwal')
@section('content')
    <div class="container-fluid mt-3">
        <button type="button" class="btn btn sm btn-primary" data-bs-toggle="modal"
        data-bs-target="#TambahModal">
        <i class="fa-solid fa-plus"></i> tambah data
    </button>


        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76%; !important;">
            <table class="table table-striped table-hover w-100 nowrap" width="100%" id="table-customer">
                <thead>
                    <tr>
                        @php
                            $no = 1;
                        @endphp
                        <th>No</th>
               
                        <th>Keterangan Libur</th>
                        <th>Awal Tanggal</th>
                        <th>Akhir Tanggal</th>
                
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwal as $c)
                        <tr>
                            <td>{{ $no++ }}</td>
                       
                            <td>{{ $c->keterangan }}</td>
                            <td>{{ $c->tanggal_awal }}</td>
                            <td>{{ $c->tanggal_akhir}}</td>
                        
                             
                     
                            <td>
                                <div class="d-flex align-items-center gap-1">
                              
                                    <button type="button" class="btn btn sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal" onclick="edit({{ $c }})">
                                    edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger delete-btn"
                                data-id="{{ $c->id_jadwal }}">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                                   
                                </div>
                            </td>

                        </tr>
                    @endforeach
                    
                </tbody>

            </table>

        </div>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Fitur Verifikasi Akun Email Selain Email Polije</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="/editjadwal" method="post">
                            @csrf
                            <input type="hidden"id="id" name="id_jadwal">
                            <div class="form-group mb-3">
                        
                                <label for="keterangan" class="form-label">Keterangan Libur</label>
                                <input type="text" class="form-control"name="keterangan" id="keterangann" aria-describedby="emailHelp">

                            </div>
                            <div class="form-group mb-3">
                        
                                <label for="tgl_awall" class="form-label">Tanggal Awal Libur</label>
                                <input type="date" class="form-control" id="tgl_awall"name="tgl_awal">

                            </div>
                            <div class="form-group mb-3">
                        
                                <label for="tgl_akhirr" class="form-label">Tanggal akhir Libur</label>
                                <input type="date" class="form-control" id="tgl_akhirr"name="tgl_akhir">

                            </div>
    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="TambahModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Data Jadwal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="/tambahjadwal" method="post">
                            @csrf
                          
    
                            <div class="form-group mb-3">
                        
                                <label for="keterangan" class="form-label">Keterangan Libur</label>
                                <input type="text" class="form-control"name="keterangan" id="keterangan">

                            </div>
                            <div class="form-group mb-3">
                        
                                <label for="tgl_awal" class="form-label">Tanggal Awal Libur</label>
                                <input type="date" class="form-control" id="tgl_awal"name="tgl_awal">

                            </div>
                            <div class="form-group mb-3">
                        
                                <label for="tgl_akhir" class="form-label">Tanggal akhir Libur</label>
                                <input type="date" class="form-control" id="tgl_akhir"name="tgl_akhir">

                            </div>
    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function edit(data) {
                console.log(data);
                document.getElementById("id").value = data.id_jadwal;
                document.getElementById("keterangann").value = data.keterangan;
                document.getElementById("tgl_awall").value = data.tanggal_awal;
                document.getElementById("tgl_akhirr").value = data.tanggal_akhir;
    
            }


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
                        fetch('/hapusjadwal/' + itemId, {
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
            $('#table-customer').DataTable()
        });

        
    </script>
@endpush
