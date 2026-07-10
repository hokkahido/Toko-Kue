<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class TransactionController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transactions = Transaction::latest()->get();

        return view('transaksi.index', compact('transactions'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        // Nanti isi proses simpan transaksi
    }

    // Menampilkan detail transaksi
    public function show($id)
    {
        $transaction = Transaction::findOrFail($id);

        return view('transaksi.detail', compact('transaction'));
    }

    // Cetak struk
    public function print($id)
    {
        $transaction = Transaction::findOrFail($id);

        return view('transaksi.struk', compact('transaction'));
    }
}