@extends('layout.main')
@section('title', 'Riwayat Transaksi')
@section('content')
    <div class="container-fluid mt-3">
        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76% !important;">
            <table class="table table-striped table-hover w-100 nowrap" width="100%" id="table-menu"
                style="height: 10% !important">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Penjualan</th>

                        <th>No Penjualan</th>

                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataaa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at }}</td>

                            <td>{{ $item->kode_tr }}</td>

                            <td>Rp {{ number_format($item->total_harga) }}</td>
                            <td>Rp 0</td>
                            <td>Rp 0</td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    {{-- <button class="btn btn-info btn-sm text-white m-0" type="submit">Cetak Ulang
                                        Nota</button> --}}

                                    <a href="/detail_trr/{{ $item->kode_tr }}" class="btn btn-sm btn-primary">detail</a>|
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal"onclick="edit({{ $item }})">
                                        bayar
                                    </button>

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

        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" onsubmit="return validateForm()">
                        @csrf
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Kode Transaksi</label>
                            <input type="text" class="form-control" name="kode_tr" id="kode_tr"@readonly(true)>
                        </div>
                        {{-- <div class="form-group mb-3">
                            <label class=" col-form-label">Nama Customer</label>
                            <input type="text" class="form-control" name="" id="customer"@readonly(true)>
                        </div> --}}

                        <div class="form-group mb-3">
                            <label class=" col-form-label">Total Harga</label>
                            <input type="text" class="form-control" name="kode_tr" id="total_harga"@readonly(true)>
                        </div>
                        <div class="form-group mb-3">
                            <label class="col-form-label">Total Bayar</label>
                            <input type="text" class="form-control" name="total_bayar" id="total_bayar"
                                oninput="updateTotalBayar()">
                        </div>

                        <div class="form-group mb-3">
                            <label class=" col-form-label">Total kembalian</label>
                            <input type="number" class="form-control" name="kembalian"id="kembalian" readonly>
                        </div>
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Total Kurang</label>
                            <input type="number" class="form-control" name="kembalian"id="kurangan" readonly>
                        </div>
                        <div class="form-group mb-3">
                            <label class=" col-form-label">No Meja</label>
                            <input type="number" class="form-control" name="no_meja"id="no_meja">
                        </div>
                        <div class="form-group mb-3">
                            <label class=" col-form-label">Pemabayaran Via</label>
                            <select class="form-control" name="model_pembayaran">

                                <option value="cash">cash</option>
                                <option value="qris">qris</option>
                                <option value="gopay">gopay</option>
                                <option value="polijepay">polijepay</option>

                                <!-- Tambahkan opsi lainnya sesuai kebutuhan -->
                            </select>
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        //fungsi validasi
        function validateForm() {
            var totalHargaInput = document.getElementById('total_harga');
            var totalBayarInput = document.getElementById('total_bayar');

            var totalHarga = parseFloat(totalHargaInput.value.replace(/\./g, '')) || 0;
            var totalBayar = parseFloat(totalBayarInput.value.replace(/\./g, '')) || 0;

            if (totalBayar < totalHarga) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Total Bayar gak Boleh Kurang",
              
                });
                return false; // Mencegah formulir dikirimkan
            }

            return true; // Formulir dapat dikirimkan
        }
        // Fungsi untuk memisahkan ribuan
        function formatRupiah(angka) {
            var reverse = angka.toString().split('').reverse().join('');
            var ribuan = reverse.match(/\d{1,3}/g);
            ribuan = ribuan.join('.').split('').reverse().join('');
            return ribuan;
        }

        // Fungsi untuk mengupdate nilai total bayar
        function updateTotalBayar() {
            var totalBayarInput = document.getElementById('total_bayar');
            var totalBayar = parseFloat(totalBayarInput.value.replace(/\./g, '')) || 0;
            totalBayarInput.value = formatRupiah(totalBayar);
            var totalHargaInput = document.getElementById('total_harga');
            var totalBayarInput = document.getElementById('total_bayar');
            var kembalianInput = document.getElementById('kembalian');
            var kurang = document.getElementById('kurangan');

            var totalHarga = parseFloat(totalHargaInput.value.replace(/\./g, '')) || 0;
            var totalBayar = parseFloat(totalBayarInput.value.replace(/\./g, '')) || 0;
            if ((totalBayar >= totalHarga)) {
                var kembalian = totalBayar - totalHarga;
                kembalianInput.value = formatRupiah(kembalian);
                kurang.value = 0;
            } else {
                var kurangg = totalHarga - totalBayar;
                kembalianInput.value = 0;
                kurang.value = formatRupiah(kurangg);
            }

        }
    </script>

    <script>
        function edit(data) {
            console.log(data);
            document.getElementById("kode_tr").value = data.kode_tr;
            // Mengambil nilai total_harga dari data
            var totalHarga = data.total_harga;

            // Memformat nilai total_harga dengan titik sebagai pemisah ribuan
            var formattedTotalHarga = totalHarga.toLocaleString('id-ID');

            // Menetapkan nilai yang diformat ke input total_harga
            document.getElementById("total_harga").value = formattedTotalHarga;
            // document.getElementById("customer").value = data.customer.nama;

            document.getElementById("no_meja").value = data.no_meja;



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
