<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class KasirController extends Controller
{
    // Menampilkan halaman kasir
    public function index()
    {
        $products = Product::all();

        return view('kasir.index', compact('products'));
    }

    // Menambahkan produk ke keranjang
    public function addToCart(Request $request)
    {
        // Nanti isi logika keranjang
    }

    // Menghapus produk dari keranjang
    public function removeFromCart($id)
    {
        // Nanti isi logika hapus keranjang
    }

    // Menampilkan halaman checkout
    public function checkout()
    {
        return view('kasir.checkout');
    }
}   