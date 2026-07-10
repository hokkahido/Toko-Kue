<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    // Laporan penjualan
    public function index()
    {
        $transactions = Transaction::all();

        $totalPendapatan = $transactions->sum('total_harga');

        return view('laporan.index', compact('transactions', 'totalPendapatan'));
    }
}