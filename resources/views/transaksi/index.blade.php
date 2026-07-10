@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Data Transaksi</h2>

    <hr>

    <table class="table table-bordered">

        <thead class="table-warning">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($transactions as $transaction)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $transaction->kode_transaksi }}</td>

            <td>{{ $transaction->tanggal }}</td>

            <td>
                Rp {{ number_format($transaction->total_harga,0,',','.') }}
            </td>

            <td>

                <a href="/transaksi/{{ $transaction->id }}"
                    class="btn btn-info btn-sm">

                    Detail

                </a>

                <a href="/transaksi/{{ $transaction->id }}/print"
                    class="btn btn-success btn-sm">

                    Cetak

                </a>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="5" class="text-center">

                Belum ada transaksi.

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection