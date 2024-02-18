@extends('layout.main')
@section('title', 'Keuangan')
@section('content')
    @include('sweetalert::alert', ['cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@9'])
    <div class="container mt-4">
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-primary" onclick="showTable('kantin')">Kantin</button>
            <button type="button" class="btn btn-warning" onclick="showTable('kurir')">Kurir</button>
        </div>

        <div class="table-responsive mt-2 bg-white p-4" style="border-radius: 20px; height:76%; !important;">
            <table id="kantinTable" class="table table-striped table-hover w-100 nowrap" style="widows: 100%">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Kantin</th>
                        <th>Total Transaksi hari ini</th>
                        <th>Total Saldo Belum Diambil</th>
                        <th>Jumlah Penarikan (Kali)</th>
                        <th>Ubah Saldo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @foreach ($kantin as $item)
                    <tr>
                        @php
                        $result = $sumHarga->firstWhere('id_kantin', $item->id_kantin);
                    @endphp
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                  
                        <td  id="totalSaldo">Rp.{{ number_format($result ? $result->total_hargapokok : 0) }}</td>
                        <td>Rp.{{ number_format($item->total_saldo) }}</td>
                        <td>{{ $item->history == null ? 0 : sizeof($item->history) }} Kali</td> 
                        <td>   @if ($result && ($item->total_saldo != $result->total_hargapokok))
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="edit({{ $item}})">
                             Ubah Saldo
                           </button>
                            @else
                            <button type="button" class="btn btn-primary" @disabled(true)>
                      Tidak Bisa Diubah
                           </button>
                            @endif</td> 
                        <td>
                         
                            <div class="d-flex justify-content-start align-items-center gap-2">
                                <div>
                                    <a href="{{ route('history-kantin', ['id' => $item->id_kantin]) }}"
                                        class="btn btn-warning">History Penarikan</a>
                                </div>
                                <div>
                                    <form action="{{ route('berikan-dana-kantin') }}" method="post" target="_blank">
                                        @csrf
                                        @method('post')
                                        <input type="text" value="{{ $item->total_saldo }}" hidden name="total_saldo">
                                        <input type="text" value="{{ $item->id_kantin }}" hidden name="id_kantin">
                                        <button type="submit" class="btn btn-primary">Berikan Ke kantin</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tr>
                </tbody>
            </table>
            <table id="kurirTable" class="table table-striped table-hover w-100 nowrap d-none" style="widows: 100%">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Kurir</th>
                        <th>Total Saldo Belum Diambil</th>
                        <th>Jumlah Penarikan (Kali)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kurir as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>Rp.{{ number_format($item->total_saldo) }}</td>
                            <td>0 Kali</td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center gap-2">
                                    <div>
                                        <a href="{{ route('history-kurir', ['id' => $item->id_kurir]) }}"
                                            class="btn btn-warning">History Penarikan</a>
                                    </div>
                                    <div>
                                        <form action="{{ route('berikan-dana-kurir', ['id' => 1]) }}" method="post" target="_blank">
                                            @method('post')
                                            @csrf
                                            <input type="text" value="{{ $item->total_saldo }}" hidden
                                                name="total_saldo">
                                            <input type="text" value="{{ $item->id_kurir }}" hidden name="id_kurir">
                                            <button type="submit" class="btn btn-primary">Berikan Ke kantin</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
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
          <h5 class="modal-title" id="exampleModalLabel">Ubah Saldo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="/keuangan/ubahsaldokantin" method="post">
                @csrf
              
<input type="hidden" name="id_kantin" id="id">
                <div class="form-group mb-3">
            
                    <label for="Total_saldo" class="form-label">Saldo</label>
                    <input type="text" class="form-control"name="total_saldo" id="Total_saldo">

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

     function edit(data) {
                console.log(data);
                document.getElementById("id").value = data.id_kantin;
                document.getElementById("Total_saldo").value = data.total_saldo;
           
                


    
            }

        function showTable(tableType) {
            // Hide all tables
            document.getElementById('kantinTable').classList.add('d-none');
            document.getElementById('kurirTable').classList.add('d-none');

            // Show the selected table
            document.getElementById(tableType + 'Table').classList.remove('d-none');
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
