@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Laporan Penjualan</h2>

    <hr>

    <!-- Ringkasan -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h5>Total Transaksi</h5>
                    <h3>{{ $transactions->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h5>Total Pendapatan</h5>
                    <h3>
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Laporan -->
    <table class="table table-bordered table-striped">

        <thead class="table-warning">
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Metode Pembayaran</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            @forelse($transactions as $transaction)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $transaction->kode_transaksi }}</td>

                <td>{{ $transaction->tanggal }}</td>

                <td>{{ $transaction->metode_pembayaran }}</td>

                <td>
                    Rp {{ number_format($transaction->total_harga,0,',','.') }}
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    Belum ada data transaksi.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection