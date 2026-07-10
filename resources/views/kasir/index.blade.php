@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>Kasir Toko Kue</h2>
    <hr>

    <table class="table table-bordered">
        <thead class="table-warning">
            <tr>
                <th>No</th>
                <th>Nama Kue</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->nama_produk }}</td>
                <td>Rp {{ number_format($product->harga,0,',','.') }}</td>
                <td>{{ $product->stok }}</td>

                <td>
                    <form action="/cart/add" method="POST">
                        @csrf

                        <input type="hidden"
                               name="product_id"
                               value="{{ $product->id }}">

                        <button class="btn btn-success btn-sm">
                            Tambah
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    Belum ada produk.
                </td>
            </tr>
        @endforelse
        </tbody>

    </table>

    <a href="/checkout" class="btn btn-primary">
        Checkout
    </a>

</div>
@endsection