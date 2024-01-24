@extends('layout.main')
@section('title', 'Kurir')
@section('content')
    <div class="container-fluid mt-3">
        {{-- <a href="/menu/create" class="btn btn-dark text-white" style="padding: 7px; border-radius:10px;">
            + Tambah menu baru
        </a> --}}
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahdata">
            Ubah Semua Biaya Jasa Ongkir Kurir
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
                        <th>email</th>
                        <th>Nama</th>
                        <th>No telfon</th>
                        <th>Total Saldo</th>
                        <th>Biaya Jasa Ongkir</th>

                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kurir as $m)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $m->email }}</td>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->telepon }}</td>
                            <td>Rp {{ number_format($m->total_saldo) }}</td>
                            <td>Rp {{ number_format($m->total_biaya_kurir) }}</td>


                            <td>
                                <div class="d-flex align-items-center gap-1" style="color: white;">
                                    {{-- <a href="/menu/{{ $m->id_menu }}/edit" class="btn btn-warning btn-sm"
                                        style="color: white;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit</a> --}}
                                    {{-- <form action="/menu/{{ $m->id }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-danger btn-sm" type="submit"
                                            onclick="confirm('Yakin ingin menghapus data ini ? ')">Hapus</button>
                                    </form> --}}
                                    {{-- <form action="/menu/{{ $m->id }}" method="post" id="delete-form">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-danger btn-sm" type="submit"
                                            onclick="deleteData()">Hapus</button>
                                    </form> --}}
                                    <form action="/kurir/{{ $m->id_kurir }}" method="post" class="delete-form">
                                        @method('DELETE')
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $m->id_kurir }}">
                                        <button class="btn btn-danger btn-sm m-0 delete-button" type="submit">
                                            <i class="fa-solid fa-trash-can"></i> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <div class="modal fade" id="tambahdata" tabindex="-1" aria-labelledby="tambahdataLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="tambahdataLabel"> Ubah Biaya jasa Ongkir Kurir</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="/ubahsemuaongkir" method="post">
                                    @csrf
                                    <div class="modal-body">

                                        <div class="form-group mb-3">
                                            <label class=" col-form-label">Biaya Jasa Ongkir Semua Kurir</label>
                                            <input type="text" class="form-control" name="total_biaya_kurir" oninput="formatCurrency(this)">
                                        </div>




                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary"
                                                data-bs-dismiss="modal">Simpan</button>

                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        function formatCurrency(input) {
                            // Hapus tanda titik atau koma jika ada
                            let valueWithoutCommas = input.value.replace(/[,.]/g, '');

                            // Format angka dengan tanda titik sebagai pemisah ribuan
                            let formattedValue = new Intl.NumberFormat('id-ID').format(valueWithoutCommas);

                            // Tampilkan nilai yang diformat pada input
                            input.value = formattedValue;
                        }
                        const deleteButtons = document.querySelectorAll('.delete-button');

                        deleteButtons.forEach(button => {
                            button.addEventListener('click', function(event) {
                                event.preventDefault();

                                const id = this.parentNode.querySelector('input[name="id"]').value;

                                Swal.fire({
                                    title: 'Hapus Data?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#d33',
                                    cancelButtonColor: '#3085d6',
                                    confirmButtonText: 'Hapus',
                                    cancelButtonText: 'Batal',
                                    showCloseButton: false,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    customClass: {
                                        container: 'my-swal'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.parentNode.action = '/kurir/' + id;
                                        this.parentNode.submit();
                                    }
                                });
                            });
                        });
                    </script>
                </tbody>
            </table>

        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#table-menu').DataTable();
        });
    </script>
@endpush
