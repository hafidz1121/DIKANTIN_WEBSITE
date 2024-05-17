@extends('layout.main')
@section('title', 'Pesanan Online')
@section('content')
    <div class="container-fluid mt-3">
        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76% !important;">
            <table class="table table-striped table-hover w-100 nowrap" width="100%" id="table-menu"
                style="height: 10% !important">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Penjualan</th>
                        <th>Kasir</th>
                        <th>No Penjualan</th>
                        <th>Nama Customer</th>
                        <th>No Telfon Customer</th>
                        <th>Biaya Ongkir</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th>Status Pengiriman</th>
                        <th>Status Konfirmasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $item)
                        @if (count($item->detail_transaksi) < 1)
                        @else
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td> {{ auth()->user()->name }} </td>
                            <td>{{ $item->kode_tr }}</td>
                            @if ($item->Customer)
                            <td>{{ $item->Customer->nama }}</td>
                            <td>{{ $item->Customer->no_telepon }}</td>
                        @else
                            <td></td>
                            <td></td>
                        @endif

                            <td>{{ $item->total_biaya_kurir }}</td>
                            <td>Rp {{ number_format($item->total_harga) }}</td>
                            <td>Rp {{ number_format($item->total_bayar) }}</td>
                            <td>Rp {{ number_format($item->kembalian) }}</td>
                            <td class="text-center"> {{ $item->status_pengiriman }}</td>
                            @if ($item->status_konfirm == 2 && $item->status_pengiriman == 'terima')
                                <td><button type="button" class="btn btn sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal" onclick="edit({{ $item }})">
                                        Belum Terkonfirmasi
                                    </button></td>
                            @elseif($item->status_konfirm == 2 && $item->status_pengiriman == 'kirim')
                                <td><button class="btn btn-sm btn-warning"disabled> Belum Terkonfirmasi</button></td>
                            @elseif($item->status_konfirm == 3 && $item->status_pengiriman == 'terima')
                                <td><button class="btn btn-sm btn-success"disabled> Terkonfirmasi</button></td>
                            @elseif($item->status_konfirm == 1 && $item->status_pengiriman == 'proses')
                                <td><button class="btn btn-sm btn-warning"disabled> Belum Terkonfirmasi</button></td>
                            @elseif($item->status_konfirm == 2 && $item->status_pengiriman == 'proses')
                                <td><button class="btn btn-sm btn-warning"disabled> Belum Terkonfirmasi</button></td>
                            @endif
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    {{-- <button class="btn btn-info btn-sm text-white m-0" type="submit">Cetak Ulang
                                        Nota</button> --}}
                                    <a href="/transaksi/{{ $item->kode_tr }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fa-solid fa-print"></i> Cetak Ulang Nota
                                    </a>
                                    <a href="/detail_tr/{{ $item->kode_tr }}" class="btn btn-sm btn-primary">detail</a>

                            </td>
                        </tr>
                        @endif
                    @endforeach

                </tbody>
            </table>

        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Fitur Konfirmasi Uang Pesanan dari kurir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/konfirmasi_pesanankurir" method="post">
                        @csrf
                        <input type="hidden"id="id" name="kode_tr">

                        <div class="form-group mb-3">
                            <label class=" col-form-label">Konfirmasi Uang Pesanan dari kurir</label>
                            <select class="form-select" id="exampleSelect"name="status_konfirm">
                                <option value="3">Konfirmasi</option>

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
            document.getElementById("id").value = data.kode_tr;

        }
    </script>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#table-menu').DataTable();
        });
    </script>
@endpush
