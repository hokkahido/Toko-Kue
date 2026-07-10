@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Detail Transaksi</h2>

    <hr>

    <table class="table">

        <tr>
            <th>Kode Transaksi</th>
            <td>{{ $transaction->kode_transaksi }}</td>
        </tr>

        <tr>
            <th>Tanggal</th>
            <td>{{ $transaction->tanggal }}</td>
        </tr>

        <tr>
            <th>Metode Pembayaran</th>
            <td>{{ $transaction->metode_pembayaran }}</td>
        </tr>

        <tr>
            <th>Total</th>
            <td>
                Rp {{ number_format($transaction->total_harga,0,',','.') }}
            </td>
        </tr>

    </table>

    <a href="/transaksi" class="btn btn-secondary">

        Kembali

    </a>

</div>

@endsection