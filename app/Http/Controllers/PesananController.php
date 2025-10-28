<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanan = Peminjaman::with(['produk', 'siswa'])->orderBy('id', 'asc')->get();
        return view('pesanan.index', compact('pesanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pesanan = Peminjaman::with(['produk', 'siswa'])->findOrFail($id);
        return view('pesanan.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $pesanan = Peminjaman::findOrFail($id);

    if ($pesanan->status == 'dipinjam') {
        $produk = Produk::find($pesanan->produk_id);
        if ($produk) {
            $produk->increment('jumlah', $pesanan->jumlah);
        }
    }

    $pesanan->delete();

    return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }

    public function updateStatus(Request $request, $id)
{
    $pesanan = Peminjaman::findOrFail($id);

    $request->validate([
        'status' => 'required|in:dipinjam,dikembalikan,ditolak',
    ]);

    $pesanan->status = $request->status;
    $pesanan->save();

    // Redirect ke index dengan semua data pesanan
    return redirect()->route('pesanan.index')->with('success', 'Status pesanan berhasil diperbarui!');
}



}
