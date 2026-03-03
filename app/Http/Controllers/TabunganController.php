<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TabunganExport;

class TabunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $query = Tabungan::where('user_id', $request->user()->id);

        // Filter by date range if provided
        if ($request->filled('start_date')) {
            $query->where('tanggal', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('tanggal', '<=', $request->end_date);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal');
        $sortDirection = $request->get('sort_direction', 'desc');

        // Validate sort column
        $allowedColumns = ['tanggal', 'tipe', 'jumlah'];
        if (!in_array($sortBy, $allowedColumns)) {
            $sortBy = 'tanggal';
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query->orderBy($sortBy, $sortDirection);

        // Secondary sort by id for consistency
        if ($sortBy !== 'tanggal') {
            $query->orderBy('tanggal', 'desc');
        }
        $query->orderBy('id', 'desc');

        $tabungan = $query->paginate(10);

        // Calculate total saldo
        $totalMasuk = Tabungan::where('user_id', $request->user()->id)
            ->where('tipe', 'masuk')
            ->sum('jumlah');

        $totalKeluar = Tabungan::where('user_id', $request->user()->id)
            ->where('tipe', 'keluar')
            ->sum('jumlah');

        $saldo = $totalMasuk - $totalKeluar;

        return Inertia::render('Tabungan/Index', [
            'tabungan' => $tabungan,
            'saldo' => $saldo,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'filters' => $request->only(['start_date', 'end_date', 'sort_by', 'sort_direction'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Tabungan/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:masuk,keluar',
            'keterangan' => 'nullable|string|max:1000',
            'lampiran' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $validated['user_id'] = $request->user()->id;

        // Handle file upload
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('lampiran', $filename, 'public');
            $validated['lampiran'] = $path;
        }

        Tabungan::create($validated);

        return redirect()->route('tabungan.index')
            ->with('message', 'Data tabungan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Tabungan $tabungan): Response
    {
        // Ensure user can only edit their own data
        if ($tabungan->user_id !== $request->user()->id) {
            abort(403);
        }

        return Inertia::render('Tabungan/Edit', [
            'tabungan' => $tabungan
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tabungan $tabungan): RedirectResponse
    {
        // Ensure user can only update their own data
        if ($tabungan->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:masuk,keluar',
            'keterangan' => 'nullable|string|max:1000',
            'lampiran' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('lampiran')) {
            // Delete old file if exists
            if ($tabungan->lampiran && Storage::disk('public')->exists($tabungan->lampiran)) {
                Storage::disk('public')->delete($tabungan->lampiran);
            }

            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('lampiran', $filename, 'public');
            $validated['lampiran'] = $path;
        }

        $tabungan->update($validated);

        return redirect()->route('tabungan.index')
            ->with('message', 'Data tabungan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Tabungan $tabungan): RedirectResponse
    {
        // Ensure user can only delete their own data
        if ($tabungan->user_id !== $request->user()->id) {
            abort(403);
        }

        // Delete file if exists
        if ($tabungan->lampiran && Storage::disk('public')->exists($tabungan->lampiran)) {
            Storage::disk('public')->delete($tabungan->lampiran);
        }

        $tabungan->delete();

        return redirect()->route('tabungan.index')
            ->with('message', 'Data tabungan berhasil dihapus!');
    }

    /**
     * Export tabungan to Excel
     */
    public function export(Request $request)
    {
        $userId = $request->user()->id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        return Excel::download(
            new TabunganExport($userId, $startDate, $endDate),
            'laporan-tabungan-' . date('Y-m-d') . '.xlsx'
        );
    }
}
