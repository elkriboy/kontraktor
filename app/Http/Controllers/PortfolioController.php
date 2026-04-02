<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // ===================== PUBLIK =====================

    // Halaman publik - tampilkan semua portofolio
    public function index()
    {
        $portfolios = Portfolio::latest()->get();
        return view('publik.index', compact('portfolios'));
    }

    // ===================== ADMIN =====================

    // Daftar portofolio di admin
    public function adminIndex()
    {
        $portfolios = Portfolio::latest()->get();
        return view('admin.portfolio.index', compact('portfolios'));
    }

    // Form tambah portofolio
    public function create()
    {
        return view('admin.portfolio.create');
    }

    // Simpan portofolio baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal'     => 'nullable|date',
            'status'      => 'required|string',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('portfolios', 'public');
        }

        Portfolio::create([
            'nama_proyek' => $request->nama_proyek,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath,
            'tanggal'     => $request->tanggal,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Proyek berhasil ditambahkan!');
    }

    // Form edit portofolio
    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolio.edit', compact('portfolio'));
    }

    // Update portofolio
    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal'     => 'nullable|date',
            'status'      => 'required|string',
        ]);

        $fotoPath = $portfolio->foto;
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($portfolio->foto) {
                Storage::disk('public')->delete($portfolio->foto);
            }
            $fotoPath = $request->file('foto')->store('portfolios', 'public');
        }

        $portfolio->update([
            'nama_proyek' => $request->nama_proyek,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath,
            'tanggal'     => $request->tanggal,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Proyek berhasil diperbarui!');
    }

    // Hapus portofolio
    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->foto) {
            Storage::disk('public')->delete($portfolio->foto);
        }
        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }
}
