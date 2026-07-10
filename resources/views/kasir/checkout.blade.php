@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Checkout</h2>

    <hr>

    <form action="/transaksi" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Pembeli</label>

            <input
                type="text"
                name="nama_pembeli"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Metode Pembayaran</label>

            <select
                name="metode_pembayaran"
                class="form-control">

                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
                <option value="Transfer">Transfer</option>

            </select>
        </div>

        <div class="mb-3">
            <label>Total Bayar</label>

            <input
                type="text"
                class="form-control"
                value="Rp 0"
                readonly>
        </div>

        <button
            type="submit"
            class="btn btn-success">

            Bayar
        </button>

    </form>

</div>

@endsection