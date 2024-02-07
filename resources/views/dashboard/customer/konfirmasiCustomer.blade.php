@extends('layout.main')
@section('title', 'Customer')
@section('content')
    <div class="container-fluid mt-3">
      

        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76%; !important;">
            <table class="table table-striped table-hover w-100 nowrap" width="100%" id="table-customer">
                <thead>
                    <tr>
                        @php
                            $no = 1;
                        @endphp
                        <th>No</th>
                        <th>ID Customer</th>
                        <th>Email</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Status Verivikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customer as $c)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $c->id_customer }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->nama }}</td>
                            <td>{{ $c->alamat }}</td>
                        
                                @if ($c->email_verified == 0)
                                    <td>Email Belum Terverivikasi</td>
                                @else
                                    <td> Email Sudah Terverifikasi</td>
                                @endif
                     
                            <td>
                                <div class="d-flex align-items-center gap-1">
                              
                                    <button type="button" class="btn btn sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal" onclick="edit({{ $c }})">
                                    Belum Tervalidasi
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
                        <form action="/verifikasi" method="post">
                            @csrf
                            <input type="hidden"id="id" name="id_customer">
    
                            <div class="form-group mb-3">
                                <label class=" col-form-label">Verifikasi Email</label>
                                <select class="form-select" id="exampleSelect"name="verifikasi">
                                    <option value="1">Verifikasi</option>
    
                                    <!-- Tambahkan opsi sesuai kebutuhan -->
                                </select>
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
                document.getElementById("id").value = data.id_customer;
    
            }
        </script>
    
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#table-customer').DataTable()
        });

        
    </script>
@endpush
