<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        // Calculate statistics
        $totalMasuk = Tabungan::where('user_id', $userId)
            ->where('tipe', 'masuk')
            ->sum('jumlah');

        $totalKeluar = Tabungan::where('user_id', $userId)
            ->where('tipe', 'keluar')
            ->sum('jumlah');

        $saldo = $totalMasuk - $totalKeluar;

        // Get recent transactions
        $recentTransactions = Tabungan::where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get monthly statistics (last 6 months)
        $monthlyStats = Tabungan::where('user_id', $userId)
            ->where('tanggal', '>=', now()->subMonths(6))
            ->selectRaw("strftime('%Y', tanggal) as year, strftime('%m', tanggal) as month, tipe, SUM(jumlah) as total")
            ->groupBy('year', 'month', 'tipe')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return Inertia::render('Dashboard', [
            'saldo' => $saldo,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'recentTransactions' => $recentTransactions,
            'monthlyStats' => $monthlyStats,
        ]);
    }
}
