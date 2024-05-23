@extends('layout.main')
@section('title', 'Transaksi')
@section('content')
    <div class="container-fluid mt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="text-dark">Daftar Transaksi</h3>
            </div>
            <div class="d-flex align-items-center">
                <div class="ml-auto">

                    <select class="form-control" onchange="location = this.value;" name="limit">
                        <option value="{{ url()->current() . '?limit=25' }}" {{ Request()->limit == 25 ? 'selected' : '' }}>25
                        </option>
                        <option value="{{ url()->current() . '?limit=50' }}" {{ Request()->limit == 50 ? 'selected' : '' }}>50
                        </option>
                        <option value="{{ url()->current() . '?limit=100' }}" {{ Request()->limit == 100 ? 'selected' : '' }}>
                            100</option>
                    </select>

                </div>
                <form action="" method="GET" class="form-inline ml-2" id="searchForm">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" id="searchInput"
                            value="{{ Request()->search }}" placeholder="Cari Transaksi..." oninput="searchOnChange()">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
                <a href="/transaksi" class="btn btn-sm btn-success"><i class="fa-solid fa-spinner"></i>refresh</a>
            </div>
        </div>
        <div class="table-responsive">

            <table class="table bg-white table-no-border-radius ">


                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Penjualan</th>
                        <th>Kasir</th>
                        <th>No Penjualan</th>
                        <th>No Meja</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td> {{ auth()->user()->name }} </td>
                            <td>{{ $item->kode_tr }}</td>
                            <td>{{ $item->no_meja }}</td>
                            <td>Rp {{ number_format($item->total_harga) }}</td>
                            <td>Rp {{ number_format($item->total_bayar) }}</td>
                            <td>Rp {{ number_format($item->kembalian) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    {{-- <button class="btn btn-info btn-sm text-white m-0" type="submit">Cetak Ulang
                                    Nota</button> --}}
                                    <a href="/transaksi/{{ $item->kode_tr }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fa-solid fa-print"></i> Cetak Ulang Nota
                                    </a>
                                    <form action="/transaksi/{{ $item->kode_tr }}" method="post" class="delete-form">
                                        @method('DELETE')
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->kode_tr }}">

                                        <button class="btn btn-danger btn-sm m-0 delete-button" type="submit">
                                            <i class="fa-solid fa-trash-can"></i> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <script>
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
                                        this.parentNode.action = '/transaksi/' + id;
                                        this.parentNode.submit();
                                    }
                                });
                            });
                        });
                    </script>
                </tbody>


            </table>
            {{ $data->withQueryString()->links() }}
        </div>
    </div>
    <script>
        function changePerPage(select) {
            location.href = select.value;
        }

        function searchOnChange() {
            clearTimeout(this.timer);
            this.timer = setTimeout(function() {
                document.getElementById('searchForm').submit();
            }, 10000); // Set a delay before submitting the form (10 seconds)
        }
    </script>

@endsection
